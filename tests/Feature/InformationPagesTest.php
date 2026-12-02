<?php

namespace Tests\Feature;

use Tests\TestCase;

class InformationPagesTest extends TestCase
{
    public function test_journalism_footer_information_pages_are_available(): void
    {
        foreach (['tentang', 'redaksi', 'kontak', 'pedoman-media-siber', 'kode-etik-jurnalistik', 'hak-jawab-koreksi', 'kebijakan-privasi', 'syarat-ketentuan', 'disclaimer'] as $page) {
            $this->get("/informasi/{$page}")->assertOk();
        }
    }
}
