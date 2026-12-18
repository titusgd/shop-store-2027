<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_page_renders_brand_and_key_sections(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('喵爪', false);
        $response->assertSee('可愛小飾品，每天多一點喵能量', false);
        $response->assertSee('逛逛新品', false);
        $response->assertSee('精選分類', false);
        $response->assertSee('最新上架', false);
        $response->assertSee('為什麼選擇喵爪', false);
        $response->assertSee('貓系可愛飾品', false);
    }
}
