<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use App\Models\User;
use App\Enums\UserRole;
use App\Models\Product;
use App\Enums\ProductStatus;
// use Laravel\Sanctum\Sanctum;
use Illuminate\Support\Facades\Auth;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\Group;
use Tests\Utils\TestCase as UtilsTestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;
// use Illuminate\Foundation\Testing\RefreshDatabase;
// use Illuminate\Foundation\Testing\DatabaseTransactions;

#[Group('zat_product_crud')]
// class ProductControllerTest extends TestCase
class ProductControllerTest extends UtilsTestCase
{
    // -> Pasado al TestCase base
    // use RefreshDatabase;
    // use DatabaseTransactions;

    private User $userAdmin;

    public function setUp(): void
    {
        parent::setUp();

        // $this->seed();
        // Pasado a nivel de cualquiera de los TestCase existentes, por el momento, no funciona.

        $this->userAdmin = $this->getUserAdmin();
        // dump($this->getUserAdmin()->role);
        // dump($this->getUserAdmin()->role->value);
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
        // -> TENIENDO en cuenta las excepciones que se puedan producir en el código a validad...
        // $response = $this->actingAs($this->userAdmin)->postJson(route('product.store'), $product);
        // -> NO TENIENDO en cuenta las excepciones que se puedan producir en el código a validad...
        $response = $this->withoutExceptionHandling()->actingAs($this->userAdmin)->postJson(route('product.store'), $product);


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
        $this->assertDatabaseHas('products', $product);
        // // o
        // $lastProduct = Product::latest()->first();
        // $this->assertSame($product['name'], $lastProduct->name);
        // $this->assertSame($product['description'], $lastProduct->description);
        // // -> Para evitar este error en la prueba de test:
        // //      Failed asserting that '100.00' is identical to 100.0.
        // // se formatea el precio a 2 decimales, sobre todo, el establecido en el Array de $product
        // // $this->assertSame(number_format($product['price'], 2), number_format($lastProduct->price, 2));
        // $this->assertSame(number_format($product['price'], 2), $lastProduct->price);
        // $this->assertSame($product['stock'], $lastProduct->stock);
        // $this->assertSame($product['status'], $lastProduct->status);

        // Se comrpueba la correcta estructura de las claves del JSON recibido como respuesta
        // $response->assertJsonStructure([
        //     'status',
        //     'message',
        //     'data' => [
        //         'id',
        //         'name',
        //         'description',
        //         'price',
        //         'stock',
        //         'status',
        //         'created_at',
        //         'updated_at',
        //     ],
        //     'error' => null,
        // ]);
        // La estructura anterior sería la completa con todos sus niveles pero, en este caso,
        // basta con los niveles de raíz
        // $response->assertJsonStructure([
        //     'status',
        //     'message',
        //     'data',
        //     'error',
        // ]);
        // que, desde el TestCase base, quedaría así:
        $this->assertJsonValidResponse($response);
        // Hasta aquí todas las posibles validaciones necesarias

        // Otras validaciones a modo de ejemplo complementario...
        // -> Obteniendo el contenido de la respuesta para disponer del JSON correspondiente
        // dd($response->getContent());
        // También, vale para sacar el fallo del test
        // o, sino, esto otro:
        // $response->dd();
        // -> Cabeceras de la respuesta y datos de la Session
        // $response->dumpHeaders();
        // $response->dumpSession();

        // $response->assertExactJson([
        //     'status' => true,
        //     'message' => __('Product status created'),
        //     'data' => [
        //         'id' => $response->json('data.id'),
        //         'name' => $product['name'],
        //         'description' => $product['description'],
        //         'price' => $product['price'],
        //         'stock' => $product['stock'],
        //         'status' => $product['status'],
        //         'created_at' => $response->json('data.created_at'),
        //         'updated_at' => $response->json('data.updated_at'),
        //     ],
        //     'error' => null,
        // ]);
        // -> O solo parte del JSON
        // $response->assertJson([
        //     'status' => true,
        //     'message' => __('Product status created'),
        //     'error' => null,
        // ]);
        // -> mediante un método compartido
        $this->assertJsonValidResponse($response);

        // -> Comprobando el número de registros en la tabla
        $this->assertDatabaseCount('products', 1);
    }
}
