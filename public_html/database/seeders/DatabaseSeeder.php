<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Les Catégories (khdemna b firstOrCreate bach mayt3awdouch)
        $cities = Category::firstOrCreate(['name' => 'Cities']);
        $cars = Category::firstOrCreate(['name' => 'Cars']);
        $architecture = Category::firstOrCreate(['name' => 'Architecture']);
        $nature = Category::firstOrCreate(['name' => 'Nature']);

        // 2. Les Users (khdemna b updateOrCreate bach t9der t'ranni l'seeder ch7al mn mera)
        User::updateOrCreate(
            ['email' => 'admin@boardsland.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
            ]
        );

        // 🚨 Hada l'user jdid dyalek bach testé bih l'email
        User::updateOrCreate(
            ['email' => 'ayoubrrrougui@gmail.com'],
            [
                'name' => 'Ayoub Rougui',
                'password' => Hash::make('password123'),
            ]
        );

        // 3. Les Produits (khdemna b updateOrCreate b title, bach maytduplikawch)
        Product::updateOrCreate(
            ['title' => 'Paris Eiffel Tower'],  
            [
                'description' => 'Elegant beige background art of the Eiffel Tower.',
                'price' => 55.00,
                'image' => 'https://images.unsplash.com/photo-1511739001486-6bfe10ce785f?w=800&q=80',
                'category_id' => $cities->id,
            ]
        );

        Product::updateOrCreate(
            ['title' => 'Classic Porsche 911'],
            [
                'description' => 'Beautiful minimalist poster of a vintage Porsche 911.',
                'price' => 45.00,
                'image' => 'https://images.unsplash.com/photo-1503376760362-f1f187fd56f1?w=800&q=80',
                'category_id' => $cars->id,
            ]
        );

        Product::updateOrCreate(
            ['title' => 'Tokyo Neon Lights'],
            [
                'description' => 'Cyberpunk style artwork of Tokyo streets.',
                'price' => 60.00,
                'image' => 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?w=800&q=80',
                'category_id' => $cities->id,
            ]
        );

        Product::updateOrCreate(
            ['title' => 'Rome Colosseum'],
            [
                'description' => 'Historical architecture art poster.',
                'price' => 50.00,
                'image' => 'https://images.unsplash.com/photo-1552832230-c0197dd311b5?w=800&q=80',
                'category_id' => $architecture->id,
            ]
        );
        
        Product::updateOrCreate(
            ['title' => 'Majestic Mountains'],
            [
                'description' => 'Nature landscape wall art.',
                'price' => 40.00,
                'image' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=800&q=80',
                'category_id' => $nature->id,
            ]
        );
    }
}