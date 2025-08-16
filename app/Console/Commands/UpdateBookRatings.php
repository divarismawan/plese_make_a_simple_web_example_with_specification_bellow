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
