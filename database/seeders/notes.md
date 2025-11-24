php artisan make:model Model -mfs

$table->dataType('name'); - migration


return [
    'name' => fake()->dataType();
] - factory


use App\Models\model
Model::factory()->count(num)->create() -> seeder


$this->call ([
    ModelSeeder::class, -> database seeder
])
