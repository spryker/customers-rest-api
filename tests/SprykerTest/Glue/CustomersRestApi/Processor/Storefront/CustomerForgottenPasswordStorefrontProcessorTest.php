<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Glue\CustomersRestApi\Processor\Storefront;

use ApiPlatform\Metadata\Post;
use Codeception\Test\Unit;
use Generated\Api\Storefront\CustomerForgottenPasswordStorefrontResource;
use Generated\Shared\Transfer\CustomerErrorTransfer;
use Generated\Shared\Transfer\CustomerResponseTransfer;
use Spryker\ApiPlatform\Exception\GlueApiException;
use Spryker\Client\Customer\CustomerClientInterface;
use Spryker\Glue\CustomersRestApi\Api\Storefront\Exception\CustomersExceptionFactory;
use Spryker\Glue\CustomersRestApi\Api\Storefront\Processor\CustomerForgottenPasswordStorefrontProcessor;
use Spryker\Glue\CustomersRestApi\CustomersRestApiConfig;
use Symfony\Component\HttpFoundation\Response;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Glue
 * @group CustomersRestApi
 * @group Processor
 * @group Storefront
 * @group CustomerForgottenPasswordStorefrontProcessorTest
 * Add your own group annotations below this line
 */
class CustomerForgottenPasswordStorefrontProcessorTest extends Unit
{
    protected const string EMAIL = 'john.doe@example.com';

    protected const string ERROR_UNKNOWN = 'customer.error.unknown';

    public function testProcessPostThrowsTooManyRequestsExceptionWhenPasswordResetRequestLimitIsReached(): void
    {
        // Arrange
        $customerForgottenPasswordStorefrontProcessor = $this->createCustomerForgottenPasswordStorefrontProcessor(
            $this->createFailedCustomerResponseTransfer(CustomersRestApiConfig::ERROR_CUSTOMER_PASSWORD_RESET_REQUEST_LIMIT_REACHED),
        );

        // Act
        $glueApiException = $this->catchGlueApiException($customerForgottenPasswordStorefrontProcessor);

        // Assert
        $this->assertSame(Response::HTTP_TOO_MANY_REQUESTS, $glueApiException->getStatusCode());
        $this->assertSame(CustomersRestApiConfig::RESPONSE_CODE_CUSTOMER_PASSWORD_RESET_REQUEST_LIMIT_EXCEEDED, $glueApiException->getErrorCode());
        $this->assertSame(CustomersRestApiConfig::RESPONSE_MESSAGE_CUSTOMER_PASSWORD_RESET_REQUEST_LIMIT_EXCEEDED, $glueApiException->getMessage());
    }

    public function testProcessPostThrowsFailedToSendEmailExceptionWhenRequestFailsForOtherReason(): void
    {
        // Arrange
        $customerForgottenPasswordStorefrontProcessor = $this->createCustomerForgottenPasswordStorefrontProcessor(
            $this->createFailedCustomerResponseTransfer(static::ERROR_UNKNOWN),
        );

        // Act
        $glueApiException = $this->catchGlueApiException($customerForgottenPasswordStorefrontProcessor);

        // Assert
        $this->assertSame(Response::HTTP_UNPROCESSABLE_ENTITY, $glueApiException->getStatusCode());
        $this->assertSame(CustomersRestApiConfig::RESPONSE_CODE_FAILED_TO_SEND_EMAIL, $glueApiException->getErrorCode());
    }

    public function testProcessPostReturnsNullWhenRequestSucceeds(): void
    {
        // Arrange
        $customerForgottenPasswordStorefrontProcessor = $this->createCustomerForgottenPasswordStorefrontProcessor((new CustomerResponseTransfer())->setIsSuccess(true));

        // Act
        $result = $customerForgottenPasswordStorefrontProcessor->process($this->createCustomerForgottenPasswordStorefrontResource(), new Post(class: CustomerForgottenPasswordStorefrontResource::class));

        // Assert
        $this->assertNull($result);
    }

    protected function createCustomerForgottenPasswordStorefrontProcessor(
        CustomerResponseTransfer $customerResponseTransfer
    ): CustomerForgottenPasswordStorefrontProcessor {
        $customerClientMock = $this->createMock(CustomerClientInterface::class);
        $customerClientMock->method('sendPasswordRestoreMail')->willReturn($customerResponseTransfer);

        return new CustomerForgottenPasswordStorefrontProcessor($customerClientMock, new CustomersExceptionFactory(new CustomersRestApiConfig()));
    }

    protected function catchGlueApiException(CustomerForgottenPasswordStorefrontProcessor $customerForgottenPasswordStorefrontProcessor): GlueApiException
    {
        try {
            $customerForgottenPasswordStorefrontProcessor->process($this->createCustomerForgottenPasswordStorefrontResource(), new Post(class: CustomerForgottenPasswordStorefrontResource::class));
        } catch (GlueApiException $glueApiException) {
            return $glueApiException;
        }

        $this->fail('GlueApiException was not thrown.');
    }

    protected function createCustomerForgottenPasswordStorefrontResource(): CustomerForgottenPasswordStorefrontResource
    {
        return (new CustomerForgottenPasswordStorefrontResource())->setEmail(static::EMAIL);
    }

    protected function createFailedCustomerResponseTransfer(string $errorMessage): CustomerResponseTransfer
    {
        return (new CustomerResponseTransfer())
            ->setIsSuccess(false)
            ->addError((new CustomerErrorTransfer())->setMessage($errorMessage));
    }
}
