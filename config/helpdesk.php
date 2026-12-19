<?php

return [
    'brand_name' => env('HELPDESK_BRAND_NAME', 'KB IT'),
    'organization' => env('HELPDESK_ORGANIZATION', 'Rumah Sakit Melati'),
    'organization_short' => env('HELPDESK_ORGANIZATION_SHORT', 'RS Melati'),
    'brand_description' => env(
        'HELPDESK_BRAND_DESCRIPTION',
        'Knowledge base troubleshooting perangkat IT: komputer, printer, jaringan, dan pendukung lainnya untuk seluruh karyawan RS Melati.'
    ),
    'office_address' => env('HELPDESK_OFFICE_ADDRESS', 'Gedung Rumah Sakit Melati'),
    'office_hours' => env('HELPDESK_OFFICE_HOURS', 'Layanan Cepat: 24 Jam / Hari Kerja'),
    'support_email' => env('HELPDESK_SUPPORT_EMAIL', 'it@rsmelati.id'),
    'support_phone' => env('HELPDESK_SUPPORT_PHONE', 'Ext. 104 / 105'),
    'support_phone_link' => env('HELPDESK_SUPPORT_PHONE_LINK', 'tel:104'),
    'support_phone_label' => env('HELPDESK_SUPPORT_PHONE_LABEL', 'Ext. 104'),
    'support_wa' => env('HELPDESK_SUPPORT_WA', '0812-3456-7890'),
    'hero_image' => env('HELPDESK_HERO_IMAGE', 'images/rs-melati.jpg'),
    'admin' => [
        'username' => env('HELPDESK_ADMIN_USERNAME', 'ADM001'),
        'name' => env('HELPDESK_ADMIN_NAME', 'Admin IT'),
        'email' => env('HELPDESK_ADMIN_EMAIL', 'admin@rsmelati.id'),
        'password' => env('HELPDESK_ADMIN_PASSWORD'),
    ],
];
