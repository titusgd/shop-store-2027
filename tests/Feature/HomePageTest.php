<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_page_renders_brand_and_key_sections(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('綴光', false);
        $response->assertSee('小飾品，把日常多點一點光', false);
        $response->assertSee('探索新品', false);
        $response->assertSee('精選分類', false);
        $response->assertSee('最新上架', false);
        $response->assertSee('為什麼選擇綴光', false);
        $response->assertSee('耳環', false);
    }
}
