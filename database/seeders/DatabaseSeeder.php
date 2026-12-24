<?php

namespace Database\Seeders;

use App\Models\{User, Category, Book, Loan};
use Database\Factories\{AuthorFactory, BookFactory};
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create(['name' => 'admin', 'email' => 'admin@samabiblio.sn', 'role' => 'admin']);
        User::factory()->create(['name' => 'biblio1', 'email' => 'biblio1@samabiblio.sn', 'role' => 'librarian']);
        User::factory()->create(['name' => 'biblio2', 'email' => 'biblio2@samabiblio.sn', 'role' => 'librarian']);
        $members = User::factory(30)->create(['role' => 'member']);

        foreach (['Roman', 'Informatique', 'Droit', 'Sciences', 'Histoire', 'Poésie', 'Économie', 'Philosophie', 'Santé', 'Géographie'] as $name) {
            Category::create(['name' => $name, 'slug' => Str::slug($name)]);
        }

        AuthorFactory::new()->count(20)->create();
        BookFactory::new()->count(100)->create();

        foreach (Book::take(8)->get() as $i => $book) {
            $date = now()->subDays($i < 3 ? 20 : 2);
            Loan::create(['user_id' => $members[$i]->id, 'book_id' => $book->id, 'borrowed_at' => $date, 'due_at' => $date->copy()->addDays(14)]);
        }
    }
}