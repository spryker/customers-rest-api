<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Glue\CustomersRestApi\Processor\Customers;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\CustomerErrorTransfer;
use Generated\Shared\Transfer\CustomerResponseTransfer;
use Generated\Shared\Transfer\CustomerTransfer;
use Generated\Shared\Transfer\RestCustomerForgottenPasswordAttributesTransfer;
use Spryker\Glue\CustomersRestApi\CustomersRestApiConfig;
use Spryker\Glue\CustomersRestApi\Dependency\Client\CustomersRestApiToCustomerClientInterface;
use Spryker\Glue\CustomersRestApi\Processor\Customers\CustomerForgottenPasswordProcessor;
use Spryker\Glue\CustomersRestApi\Processor\Mapper\CustomerForgottenPasswordResourceMapperInterface;
use Spryker\Glue\CustomersRestApi\Processor\RestResponseBuilder\CustomerRestResponseBuilder;
use Spryker\Glue\GlueApplication\Rest\JsonApi\RestResourceBuilder;
use Symfony\Component\HttpFoundation\Response;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Glue
 * @group CustomersRestApi
 * @group Processor
 * @group Customers
 * @group CustomerForgottenPasswordProcessorTest
 * Add your own group annotations below this line
 */
class CustomerForgottenPasswordProcessorTest extends Unit
{
    protected const string ERROR_UNKNOWN = 'customer.error.unknown';

    public function testSendPasswordRestoreMailReturnsTooManyRequestsErrorWhenPasswordResetRequestLimitIsReached(): void
    {
        // Arrange
        $customerForgottenPasswordProcessor = $this->createCustomerForgottenPasswordProcessor(
            $this->createFailedCustomerResponseTransfer(CustomersRestApiConfig::ERROR_CUSTOMER_PASSWORD_RESET_REQUEST_LIMIT_REACHED),
        );

        // Act
        $restResponse = $customerForgottenPasswordProcessor->sendPasswordRestoreMail(new RestCustomerForgottenPasswordAttributesTransfer());

        // Assert
        $restErrorMessageTransfers = $restResponse->getErrors();
        $this->assertCount(1, $restErrorMessageTransfers);
        $this->assertSame(Response::HTTP_TOO_MANY_REQUESTS, $restErrorMessageTransfers[0]->getStatus());
        $this->assertSame(CustomersRestApiConfig::RESPONSE_CODE_CUSTOMER_PASSWORD_RESET_REQUEST_LIMIT_EXCEEDED, $restErrorMessageTransfers[0]->getCode());
        $this->assertSame(CustomersRestApiConfig::RESPONSE_MESSAGE_CUSTOMER_PASSWORD_RESET_REQUEST_LIMIT_EXCEEDED, $restErrorMessageTransfers[0]->getDetail());
    }

    public function testSendPasswordRestoreMailReturnsEmailNotSentErrorWhenRequestFailsForOtherReason(): void
    {
        // Arrange
        $customerForgottenPasswordProcessor = $this->createCustomerForgottenPasswordProcessor(
            $this->createFailedCustomerResponseTransfer(static::ERROR_UNKNOWN),
        );

        // Act
        $restResponse = $customerForgottenPasswordProcessor->sendPasswordRestoreMail(new RestCustomerForgottenPasswordAttributesTransfer());

        // Assert
        $restErrorMessageTransfers = $restResponse->getErrors();
        $this->assertCount(1, $restErrorMessageTransfers);
        $this->assertSame(Response::HTTP_UNPROCESSABLE_ENTITY, $restErrorMessageTransfers[0]->getStatus());
        $this->assertSame(CustomersRestApiConfig::RESPONSE_CODE_FAILED_TO_SEND_EMAIL, $restErrorMessageTransfers[0]->getCode());
    }

    public function testSendPasswordRestoreMailReturnsNoContentResponseWhenRequestSucceeds(): void
    {
        // Arrange
        $customerForgottenPasswordProcessor = $this->createCustomerForgottenPasswordProcessor((new CustomerResponseTransfer())->setIsSuccess(true));

        // Act
        $restResponse = $customerForgottenPasswordProcessor->sendPasswordRestoreMail(new RestCustomerForgottenPasswordAttributesTransfer());

        // Assert
        $this->assertCount(0, $restResponse->getErrors());
        $this->assertSame(Response::HTTP_NO_CONTENT, $restResponse->getStatus());
    }

    protected function createCustomerForgottenPasswordProcessor(CustomerResponseTransfer $customerResponseTransfer): CustomerForgottenPasswordProcessor
    {
        $customerClientMock = $this->createMock(CustomersRestApiToCustomerClientInterface::class);
        $customerClientMock->method('sendPasswordRestoreMail')->willReturn($customerResponseTransfer);

        $customerForgottenPasswordResourceMapperMock = $this->createMock(CustomerForgottenPasswordResourceMapperInterface::class);
        $customerForgottenPasswordResourceMapperMock->method('mapCustomerForgottenPasswordAttributesToCustomerTransfer')->willReturn(new CustomerTransfer());

        return new CustomerForgottenPasswordProcessor(
            $customerClientMock,
            $customerForgottenPasswordResourceMapperMock,
            new CustomerRestResponseBuilder(new RestResourceBuilder(), new CustomersRestApiConfig()),
        );
    }

    protected function createFailedCustomerResponseTransfer(string $errorMessage): CustomerResponseTransfer
    {
        return (new CustomerResponseTransfer())
            ->setIsSuccess(false)
            ->addError((new CustomerErrorTransfer())->setMessage($errorMessage));
    }
}
