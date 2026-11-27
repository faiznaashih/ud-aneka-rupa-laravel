<?php

// Data rekening tujuan transfer. Nilainya diambil dari file .env
return [
    'bank'       => env('BANK_NAMA', ''),
    'no_rek'     => env('BANK_NO_REK', ''),
    'atas_nama'  => env('BANK_ATAS_NAMA', ''),
];