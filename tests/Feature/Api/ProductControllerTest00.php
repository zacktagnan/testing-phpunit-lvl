<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use App\Models\User;
use App\Enums\UserRole;
use App\Models\Product;
use App\Enums\ProductStatus;
// use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\Group;
use Tests\Utils\TestCase as UtilsTestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;

#[Group('zat_product_crud')]
// class ProductControllerTest extends TestCase
class ProductControllerTest00 extends UtilsTestCase
{
    // use RefreshDatabase;

    private User $userAdmin;

    public function setUp(): void
    {
        parent::setUp();
        $this->userAdmin = $this->getUserAdmin();
    }

    #[Test]
    public function status_response_200_when_a_product_is_created(): void
    {
        // dump(route('product.store'));
        // dump($this->userAdmin->role->value);
        // dd($this->userAdmin->role, $this->userAdmin->isAdmin());
        // PREPARATORIA
        $product = [
            'name' => 'Test Product',
            'description' => 'Test Description',
            'price' => 100.00,
            'stock' => 10,
            'status' => ProductStatus::AVAILABLE,
        ];

        // LLAMADA
        // $response = $this->postJson(route('product.store'), $product);
        $response = $this->actingAs($this->userAdmin)->postJson(route('product.store'), $product);
        // $response = $this->actingAs($this->userAdmin, 'sanctum')->postJson(route('product.store'), $product);
        // ============================================================================================
        // dd('userAdmin->role', $this->userAdmin->role);
        // $this->userAdmin->update([
        //     'role' => UserRole::ADMIN->value
        // ]);
        // ============================================================================================
        // // Sanctum::actingAs($this->userAdmin, [], 'web');
        // $response = $this->postJson(route('product.store'), $product);
        // $this->userAdmin = User::factory()->create([
        //     'role' => UserRole::ADMIN->value, // Asigna el rol 'admin' al usuario
        // ]);
        ////Sanctum::actingAs($this->userAdmin);
        // Esto simula una sesión y asegura que se autentique como estado con Sanctum
        // $this->withHeader('Accept', 'application/json');
        // Sanctum::actingAs(
        //     User::factory()->create(),
        //     ['*'],
        //     'web',
        // );
        // dd('Auth->user() después del Sanctum::actingAs() del test', Auth::user());
        ////$response = $this->postJson(route('product.store'), $product);
        // $response = $this->postJson(route('product.store'), $product, [
        //     'Authorization' => 'Bearer ' . $this->userAdmin->createToken('Test')->plainTextToken,
        // ]);


        // $token = $this->userAdmin->createToken('Test')->plainTextToken;
        // // $this->actingAs($this->userAdmin)
        // $response = $this->actingAs($this->userAdmin)->postJson(
        //     route('product.store'),
        //     $product,
        //     ['Authorization' => 'Bearer ' . $token]
        // );

        // VERIFICACION
        // - Se comprueba que la respuesta es correcta
        // $response->assertStatus(200);
        // // o
        // $response->assertStatus(Response::HTTP_OK);
        // o
        $response->assertOk();

        // - Se comprueba que el registro se ha creado
        // $this->assertDatabaseHas('products', $product);
        // // o
        // $lastProduct = Product::latest()->first();
        // $this->assertSame($product['name'], $lastProduct->name);
        // $this->assertSame($product['description'], $lastProduct->description);
        // $this->assertSame($product['price'], $lastProduct->price);
        // $this->assertSame($product['stock'], $lastProduct->stock);
        // $this->assertSame($product['status'], $lastProduct->status);
    }
}
