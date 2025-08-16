# Timedoor Backend Programming Exam

## Project Test

### Introduction
This project is built using PHP version 8.4.11 and Laravel version 12

Using Bootstrap to simplify the layout and speed up development

### Setup Project

1. Clone the repository:
   git clone https://github.com/divarismawan/plese_make_a_simple_web_example_with_specification_bellow.git

2. Open the project in code editor (VS Code).

3. Configure the database in the `.env` file:
   Set the following values with your MySQL credentials:
   - `DB_DATABASE`
   - `DB_USERNAME`
   - `DB_PASSWORD`

   Please ensure the following settings are properly configured (adjust if needed):
   - `DB_CONNECTION=mysql`
   - `CACHE_STORE=array`
   - `SESSION_DRIVER=file`

4. Generate the application key:
   `php artisan key:generate`

5. Run migrations to create the required tables:
   `php artisan migrate`.

   ![missing image](assets/Screenshot1.png)
   
   ```php
   public function up(): void{
      Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('book_title');
            $table->date('book_release');
            $table->unsignedBigInteger('book_author');
            $table->unsignedBigInteger('book_category');
            $table->decimal('avg_rating', 4, 2)->default(0);
            $table->unsignedInteger('voters')->default(0);
            $table->timestamps();
            $table->softDeletes(); 

            $table->foreign('book_author')
                  ->references('id')
                  ->on('authors');
                  
            $table->foreign('book_category')
                  ->references('id')
                  ->on('book_categories');
            
      });
   }
   ```

6. Seed the database with sample data:
   `php artisan db:seed`
   (The seeder uses Faker to generate data, with some adjustments for testing purposes.)

   ![missing image](assets/Screenshot2.png)
   
   ```php
   public function run(): void{
        $faker = Faker::create();

        $books = range(1, 100000);
        $batchSize = 5000;
        $data = [];

        foreach (range(1, 1000) as $bookId) {
            for ($r = 1; $r <= 10; $r++) {
                $data[] = [
                    'book_id' => $bookId,
                    'rate' => $faker->numberBetween(1, 10),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                if (count($data) % $batchSize === 0) {
                    Rating::insert($data);
                    $data = [];
                }
            }
        }

        // Generate random rate
        for ($i = count($data) + 1; $i <= 500000; $i++) {
            $data[] = [
                'book_id' => $faker->randomElement($books),
                'rate' => $faker->numberBetween(1, 10),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if ($i % $batchSize === 0) {
                Rating::insert($data);
                $data = [];
            }
        }

        if (!empty($data)) {
            Rating::insert($data);
        }
    }
   ```

7. Sync book ratings (`avg_rate` and `voters` in table `books`) with data from the `rating` table:
   `php artisan books:update-ratings`
   (Wait until a success notification appears in the terminal.)

   ```php
   <?php
         namespace App\Console\Commands;

         use Illuminate\Console\Command;
         use Illuminate\Support\Facades\DB;

         class UpdateBookRatings extends Command
         {
            /**
            * The name and signature of the console command.
            */
            protected $signature = 'books:update-ratings';

            /**
            * The console command description.
            */
            protected $description = 'Update the voters and avg_rating columns in the books table based on data from the ratings table';

            /**
            * Execute the console command.
            */
            public function handle(){
               DB::table('books')
                     ->leftJoin(DB::raw('(SELECT book_id, COUNT(*) AS voters, AVG(rate) AS avg_rating 
                                          FROM ratings 
                                          GROUP BY book_id) as r'), 'books.id', '=', 'r.book_id')
                     ->update([
                        'books.voters' => DB::raw('IFNULL(r.voters, 0)'),
                        'books.avg_rating' => DB::raw('IFNULL(ROUND(r.avg_rating, 2), 0)')
                     ]);

               $this->info('The voters and avg_rating columns have been successfully updated');
            }
         }
   ```

8. Serve the project locally:
   `php artisan serve`
   to view the initial page display.

   ![missing image](assets/Screenshot3.png)

### Input Rating

![missing image](assets/Screenshot4.png)

When submitting a book rating, the user must first select the author’s name. Only after selecting the author can the user choose the book title and provide a rating from 1 to 10. Each input is presented as a dropdown menu. 

```php
   public function storeRate(Request $request){
      $request->validate([
         'author_id' => 'required|exists:authors,id',
         'book_id' => 'required|exists:books,id',
         'rate' => 'required|integer|min:1|max:10',
      ]);

      $rating = Rating::create([
         'book_id' => $request->book_id,
         'rate' => $request->rate,
      ]);

      // Update rate and voters
      $rateData = Rating::where('book_id', $request->book_id)->get();
      $avgRate = $rateData->avg('rate');
      $voters = $rateData->count();

      Book::where('id', $request->book_id)->update([
         'avg_rating' => $avgRate,
         'voters' => $voters,
      ]);

      return redirect('/')->with('success', 'Rating has been successfully submitted!');
   }
```

After submitting a rating, the system stores the entry in the rating table and updates the ```avg_rating``` and ```voters``` columns for the corresponding book. User will receive a notification (alert) confirming that the input was successfully saved and will be redirected to the main page.