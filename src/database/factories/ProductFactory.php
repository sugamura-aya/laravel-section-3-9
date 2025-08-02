<?php

/**UUIDの確認(ID表示) */
namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
  protected $model = Product::class;

  public function definition()
  {
    return [
      'name' => $this->faker->word,
      'price' => $this->faker->randomNumber,
      'uuid' => $this->faker->uuid
    ];
  }
}

/**モデルの中の設定で ID を非表示にして UUID を表示させる */
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
  protected $fillable = [
    'uuid', 'name', 'price',
  ];

  protected $hidden = [
    'id', 'created_at', 'updated_at'
  ];
  use HasFactory;
}

