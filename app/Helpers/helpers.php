<?php

/**
 * Custom helper functions
 */

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Crypt;

if (!function_exists('getDisplayDateFormat')) {
    /**
     * Get the date format from config to display date in UI.
     *
     * @return string
     */
    function getDisplayDateFormat()
    {
        return config('constant.display_date_format');
    }
}

if (!function_exists('showDateWithFormat')) {
    /**
     * Format the date as per supplied format to
     * display date in UI.
     * e.g. 10-23-2022
     *
     * @param string $date Date or datetime string
     * @param string $format Date format
     * @return string
     */
    function showDateWithFormat($date, $format = '')
    {
        if (empty($format)) {
            $format = getDisplayDateFormat();
        }

        $formattedDate = '';
        try {
            if (empty($date) || strtotime($date) === false) {
                $formattedDate = '';
            } else {
                $formattedDate = Carbon::parse($date)->format($format);
            }
        } catch (\Exception $e) {
        }
        return $formattedDate;
    }
}

if (!function_exists('getCurrentDate')) {
    /**
     * Get the current date in specified format
     *
     * @param string $format
     * @return string
     */
    function getCurrentDate($format = 'Y-m-d')
    {
        return Carbon::now()->format($format);
    }
}



if (!function_exists('showNumberWithFormat')) {
    /**
     * Display number with format
     *
     * @param float $total
     * @param int $decimals
     * @return string
     */
    function showNumberWithFormat($total = '', $decimals = 0)
    {
        if (empty($total)) {
            return '';
        }

        return number_format($total, $decimals);
    }
}

if (!function_exists('getColumnStatus')) {
    /**
     * Get column status.
     *
     * @return array
     */
    function getColumnStatus()
    {
        $status = [];
        $column = config('constant.column_status');
        if (!empty($column)) {
            $status =  explode(",", $column);
        }
        return $status;
    }
}

if (!function_exists('getInvoiceStatus')) {
    /**
     * Get the pet status
     *
     * @param string $status
     * @return string
     */
    function getInvoiceStatus($status = "")
    {
        if ($status == 'pending') {
            return __('Pending');
        } else if ($status == 'paid') {
            return __('Paid');
        } else if ($status == 'overdue') {
            return __('Overdue');
        } else if ($status == 'capture_pending') {
            return __('Capture Pending');
        } else if ($status == 'authorized') {
            return __('Authorized');
        } else if ($status == 'captured') {
            return __('Captured');
        } else if ($status == 'failed') {
            return __('Failed');
        } else {
            return $status;
        }
    }
}

if (!function_exists('getInvoiceStatusButtonClass')) {
    /**
     * Get the pet status
     *
     * @param string $status
     * @return string
     */
    function getInvoiceStatusButtonClass($status = "")
    {
        if ($status == 'pending') {
            return "label label-lg label-default";
        } else if ($status == 'succeeded') {
            return "label label-lg label-success";
        } else if ($status == 'overdue') {
            return "label label-lg label-danger";
        } else if ($status == 'captured') {
            return "label label-lg label-success";
        } else if ($status == 'failed') {
            return "label label-lg label-danger";
        } else if (in_array($status, ['authorized', 'capture_pending'], true)) {
            return "label label-lg label-info";
        } else {
            return "label label-lg label-default";
        }
    }
}

if (!function_exists('getSelectPaymentStatus')) {
    /**
     * Get column status.
     *
     * @return array
     */
    function getSelectPaymentStatus()
    {
        $status = [];
        return config('constant.select_payment_status');
    }
}

if (!function_exists('encryptId')) {
    function encryptId($id)
    {
        return Crypt::encryptString($id);
    }
}

if (!function_exists('decryptId')) {
    function decryptId($id)
    {
        try {
            return Crypt::decryptString($id);
        } catch (\Exception $e) {
            return null;
        }
    }
}

if (!function_exists('geStatusButtonClass')) {
    /**
     * Get the pet status
     *
     * @param string $status
     * @return string
     */
    function geStatusButtonClass($status = "")
    {
       if ($status == '1') {
            return "label label-lg label-success";
        } else if ($status == '0') {
            return "label label-lg label-danger";
        } else {
            return "label label-lg label-default";
        }
    }
}

if (!function_exists('getSelectInvoiceType')) {
    /**
     * Get Invoice Type.
     *
     * @return array
     */
    function getSelectInvoiceType()
    {
        $status = [];
        return config('constant.select_invoice_type');
    }
}

if (!function_exists('invoiceType')) {
    /**
     * Get Invoice Type.
     *
     * @return array
     */
    function invoiceType($typeId = "")
    {
        $status = [];
        $types = getSelectInvoiceType();
        return isset($types[$typeId]) ? $types[$typeId] : $types[1];
    }
}

if (!function_exists('removeSpaceFromString')) {
    function removeSpaceFromString($number)
    {
        $number = trim((string) $number);
        if ($number === '') {
            return null;
        }

        return preg_replace('/[^\p{N}]/u', '', $number);
    }
}

if (!function_exists('formatUSPhoneNumber')) {
    function formatUSPhoneNumber($phone)
    {
        if (empty($phone)) {
            return '';
        }

        // Remove all non-numeric characters
        $phone = preg_replace('/\D/', '', $phone);

        // Remove US country code (1) if 11 digits
        if (strlen($phone) === 11 && substr($phone, 0, 1) === '1') {
            $phone = substr($phone, 1);
        }

        // Format 10-digit US phone numbers
        if (strlen($phone) === 10) {
            return sprintf(
                '(%s) %s-%s',
                substr($phone, 0, 3),
                substr($phone, 3, 3),
                substr($phone, 6, 4)
            );
        }

        // Return original value if invalid
        return $phone;
    }
}