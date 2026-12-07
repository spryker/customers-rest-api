<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\CustomersRestApi\Processor\Customers;

use Generated\Shared\Transfer\CustomerResponseTransfer;
use Generated\Shared\Transfer\RestCustomerForgottenPasswordAttributesTransfer;
use Spryker\Glue\CustomersRestApi\CustomersRestApiConfig;
use Spryker\Glue\CustomersRestApi\Dependency\Client\CustomersRestApiToCustomerClientInterface;
use Spryker\Glue\CustomersRestApi\Processor\Mapper\CustomerForgottenPasswordResourceMapperInterface;
use Spryker\Glue\CustomersRestApi\Processor\RestResponseBuilder\CustomerRestResponseBuilderInterface;
use Spryker\Glue\GlueApplication\Rest\JsonApi\RestResponseInterface;

class CustomerForgottenPasswordProcessor implements CustomerForgottenPasswordProcessorInterface
{
    public function __construct(
        protected CustomersRestApiToCustomerClientInterface $customerClient,
        protected CustomerForgottenPasswordResourceMapperInterface $customerForgottenPasswordResourceMapper,
        protected CustomerRestResponseBuilderInterface $customerRestResponseBuilder,
    ) {
    }

    public function sendPasswordRestoreMail(
        RestCustomerForgottenPasswordAttributesTransfer $restCustomerForgottenPasswordAttributesTransfer
    ): RestResponseInterface {
        $customerTransfer = $this->customerForgottenPasswordResourceMapper
            ->mapCustomerForgottenPasswordAttributesToCustomerTransfer($restCustomerForgottenPasswordAttributesTransfer);
        $customerResponseTransfer = $this->customerClient->sendPasswordRestoreMail($customerTransfer);

        if ($this->isPasswordResetRequestLimitReached($customerResponseTransfer)) {
            return $this->customerRestResponseBuilder->createPasswordResetRequestLimitExceededErrorResponse();
        }

        if (!$customerResponseTransfer->getIsSuccess()) {
            return $this->customerRestResponseBuilder->createEmailNotSentErrorResponse();
        }

        return $this->customerRestResponseBuilder->createNoContentResponse();
    }

    protected function isPasswordResetRequestLimitReached(CustomerResponseTransfer $customerResponseTransfer): bool
    {
        foreach ($customerResponseTransfer->getErrors() as $customerErrorTransfer) {
            if ($customerErrorTransfer->getMessage() === CustomersRestApiConfig::ERROR_CUSTOMER_PASSWORD_RESET_REQUEST_LIMIT_REACHED) {
                return true;
            }
        }

        return false;
    }
}
