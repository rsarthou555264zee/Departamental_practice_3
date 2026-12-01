<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{

    public function run(?User $admin = null): void
    {
        $admin ??= User::where('is_admin', true)->firstOrFail();

        $books = [
            ['The Library at the End of the Road', 'Elena Marquez', 'Fiction', 450.00, 'Available',
                'A quiet novel about a librarian who keeps a small-town library alive and the strangers who find their way to it.'],
            ['A Map of Quiet Places', 'Daniel Reyes', 'Fiction', 395.50, 'Unavailable',
                'A traveler follows an old hand-drawn map across the islands, searching for places that offer peace and second chances.'],
            ['Everyday Budgeting for Beginners', 'Maria Santos', 'Nonfiction', 299.00, 'Available',
                'A practical introduction to tracking expenses, saving, and building a simple monthly budget.'],
            ['A Practical Guide to Urban Gardening', 'Jose Villanueva', 'Nonfiction', 520.00, 'Unavailable',
                'Step-by-step advice on growing vegetables and herbs in small city spaces such as balconies and rooftops.'],
            ['Introduction to Web Development', 'Andrea Cruz', 'Academic', 1250.00, 'Available',
                'Covers HTML, CSS, JavaScript, and server-side basics for first-year IT and computer science students.'],
            ['Fundamentals of Database Design', 'Ramon Dela Cruz', 'Academic', 1475.75, 'Unavailable',
                'Explains data modeling, normalization, SQL, and relational database design with worked examples.'],
            ['Mia and the Missing Kite', 'Liza Fernandez', "Children's Books", 225.00, 'Available',
                'A colorful picture book about a young girl who searches her neighborhood for her runaway kite.'],
            ['Counting Stars with Lolo', 'Paolo Garcia', "Children's Books", 199.00, 'Unavailable',
                'A gentle bedtime story in which a child and her grandfather count the stars and learn numbers together.'],
        ];

        foreach ($books as [$title, $author, $category, $price, $status, $description]) {
            $admin->books()->updateOrCreate(
                ['title' => $title],
                [
                    'author' => $author,
                    'category' => $category,
                    'unit_price' => $price,
                    'availability_status' => $status,
                    'description' => $description,
                ]
            );
        }
    }
}
