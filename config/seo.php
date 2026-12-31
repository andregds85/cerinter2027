<?php

return [

    /*
    |--------------------------------------------------------------------------
    | SEO / Posicionamento
    |--------------------------------------------------------------------------
    | Configurações centrais de SEO usadas pelo partial resources/views/partials/seo.blade.php.
    | Ajuste APP_URL no .env para o domínio público (ex.: https://www.cerintersc.com.br).
    */

    'site_name' => 'Cerinter SC',

    'title' => 'Cerinter SC | Central de Transporte e Transferência de Pacientes – SES/SC',

    'description' => 'Cerinter SC – Central de Transporte e Transferência de Pacientes da Secretaria de Estado da Saúde de Santa Catarina (SES/SC). Transporte terrestre e aéreo de pacientes, regulação e monitoramento em tempo real.',

    'keywords' => 'Cerinter, Cerinter SC, CerinterSC, Central de Transporte SC, Central de Transferência de Pacientes, transporte de pacientes UTI, transporte aeromédico Santa Catarina, regulação de leitos SC, Secretaria de Estado da Saúde de Santa Catarina, SES SC, ambulância SC',

    'url' => rtrim(env('APP_URL', 'https://www.cerintersc.com.br'), '/'),

    'locale' => 'pt_BR',

    'image' => '/img/og-cerinter.png',

    'image_width' => 1200,

    'image_height' => 630,

    'image_alt' => 'Cerinter SC – Central de Transporte e Transferência de Pacientes da Secretaria de Estado da Saúde de Santa Catarina',

    'author' => 'Secretaria de Estado da Saúde de Santa Catarina',

    'theme_color' => '#007a3d',

    // Verificações de proprietário (Google Search Console / Bing Webmaster Tools).
    // Preencha via .env: GOOGLE_SITE_VERIFICATION=seu-codigo
    'google_verification' => env('GOOGLE_SITE_VERIFICATION'),

    'bing_verification' => env('BING_SITE_VERIFICATION'),

];
