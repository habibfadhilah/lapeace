<?php
return [
    // Atur LAPEACE_REGISTRASI=false di file .env untuk menutup halaman Daftar (misalnya saat deployment)
    'registrasi' => filter_var(env('LAPEACE_REGISTRASI', true), FILTER_VALIDATE_BOOLEAN),
];
