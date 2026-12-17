<?php
/**
 * Copyright © Mago Assistant
 */
declare(strict_types=1);

namespace MagoAssistant\Mago\Api\Tool;

/**
 * A tool can select a reason without providing text to the AI provider.
 *
 * @api
 */
enum ToolError: string
{
    case MissingStoreView = 'missing_store_view';
    case MissingSku = 'missing_sku';
    case TooManySkus = 'too_many_skus';
    case InvalidId = 'invalid_id';
    case AccessDenied = 'access_denied';
    case UnknownTool = 'unknown_tool';
    case InvalidCharacter = 'invalid_character';
    case AdminUrl = 'admin_url';
    case CustomerText = 'customer_text';
    case MaskedValue = 'masked_value';
    case ChangedCall = 'changed_call';

    /**
     * Keep the string error for callers that already check or display it.
     *
     * @return array{error:string,error_code:string}
     */
    public function result(): array
    {
        $message = match ($this) {
            self::MissingStoreView => 'Choose a store view.',
            self::MissingSku => 'Provide the product SKU.',
            self::TooManySkus => 'Too many SKUs in one call. Split them over several calls.',
            self::InvalidId => 'Choose an available ID. Use the status action to list the options.',
            self::AccessDenied => 'Access denied. Ask an administrator to check your permissions for this action.',
            self::UnknownTool => 'This tool is unavailable. Choose an available tool.',
            self::InvalidCharacter => 'An argument contains an invisible control character. Nothing was saved. '
                . 'Send the call again with the intended character written out.',
            self::AdminUrl => 'This action would write an admin URL into data. Ask the administrator to enter it '
                . 'directly on the form or in the request.',
            self::CustomerText => 'This action would copy text a customer wrote into store data. Ask the '
                . 'administrator to enter the text directly on the form or in the request.',
            self::MaskedValue => 'This action refers to a value that is masked for privacy. Ask the administrator '
                . 'to enter it directly on the form or in the request.',
            self::ChangedCall => 'What this action sends has changed since it was shown, so nothing was done. '
                . 'Propose the action again, so the admin can confirm what is sent now.',
        };

        return ['error' => $message, 'error_code' => $this->value];
    }
}
