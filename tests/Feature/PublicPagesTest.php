<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    public function test_about_page_is_available_at_a_distinct_route(): void
    {
        $response = $this->get('/tentang-kami');

        $response->assertOk();
        $response->assertSeeText('TENTANG CONCERTIFY');
        $response->assertSeeText('Lebih dari sekadar tiket');
    }
}
