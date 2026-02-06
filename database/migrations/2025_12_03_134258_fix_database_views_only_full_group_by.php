<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Fix database views to be compatible with MySQL ONLY_FULL_GROUP_BY mode
 * 
 * This migration fixes three views that violate ONLY_FULL_GROUP_BY by adding
 * all non-aggregated columns to the GROUP BY clause:
 * 
 * 1. v_active_loans - Added loan_code, member_code, member_name, loan_date, 
 *    due_date, days_overdue, status to GROUP BY
 * 
 * 2. v_books_complete - Added isbn, title, category_name, publisher_name,
 *    publication_year, stock_total, stock_available, language to GROUP BY
 * 
 * 3. v_member_statistics - Added member_code, full_name, member_type to GROUP BY
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Fix v_active_loans view
        DB::statement('DROP VIEW IF EXISTS v_active_loans');
        
        DB::statement("
            CREATE VIEW v_active_loans AS
            SELECT 
                l.loan_id,
                l.loan_code,
                m.member_code,
                m.full_name AS member_name,
                l.loan_date,
                l.due_date,
                (TO_DAYS(CURDATE()) - TO_DAYS(l.due_date)) AS days_overdue,
                l.status,
                COUNT(ld.book_id) AS total_books
            FROM loans l
            INNER JOIN members m ON l.member_id = m.member_id
            INNER JOIN loan_details ld ON l.loan_id = ld.loan_id
            WHERE l.status IN ('Borrowed', 'Overdue')
            GROUP BY 
                l.loan_id,
                l.loan_code,
                m.member_code,
                m.full_name,
                l.loan_date,
                l.due_date,
                l.status
        ");

        // Fix v_books_complete view
        DB::statement('DROP VIEW IF EXISTS v_books_complete');
        
        DB::statement("
            CREATE VIEW v_books_complete AS
            SELECT 
                b.book_id,
                b.isbn,
                b.title,
                c.category_name,
                p.publisher_name,
                GROUP_CONCAT(a.author_name SEPARATOR ', ') AS authors,
                b.publication_year,
                b.stock_total,
                b.stock_available,
                b.language
            FROM books b
            LEFT JOIN categories c ON b.category_id = c.category_id
            LEFT JOIN publishers p ON b.publisher_id = p.publisher_id
            LEFT JOIN book_authors ba ON b.book_id = ba.book_id
            LEFT JOIN authors a ON ba.author_id = a.author_id
            GROUP BY 
                b.book_id,
                b.isbn,
                b.title,
                c.category_name,
                p.publisher_name,
                b.publication_year,
                b.stock_total,
                b.stock_available,
                b.language
        ");

        // Fix v_member_statistics view
        DB::statement('DROP VIEW IF EXISTS v_member_statistics');
        
        DB::statement("
            CREATE VIEW v_member_statistics AS
            SELECT 
                m.member_id,
                m.member_code,
                m.full_name,
                m.member_type,
                COUNT(DISTINCT l.loan_id) AS total_loans,
                COALESCE(SUM(f.fine_amount), 0) AS total_fines,
                COALESCE(SUM(CASE WHEN f.payment_status = 'Unpaid' THEN f.fine_amount ELSE 0 END), 0) AS unpaid_fines
            FROM members m
            LEFT JOIN loans l ON m.member_id = l.member_id
            LEFT JOIN fines f ON m.member_id = f.member_id
            GROUP BY 
                m.member_id,
                m.member_code,
                m.full_name,
                m.member_type
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restore original views from finpro.sql (with GROUP BY issues)
        // Note: These will fail in ONLY_FULL_GROUP_BY mode
        
        DB::statement('DROP VIEW IF EXISTS v_active_loans');
        DB::statement("
            CREATE VIEW v_active_loans AS
            SELECT 
                l.loan_id,
                l.loan_code,
                m.member_code,
                m.full_name AS member_name,
                l.loan_date,
                l.due_date,
                (TO_DAYS(CURDATE()) - TO_DAYS(l.due_date)) AS days_overdue,
                l.status,
                COUNT(ld.book_id) AS total_books
            FROM loans l
            INNER JOIN members m ON l.member_id = m.member_id
            INNER JOIN loan_details ld ON l.loan_id = ld.loan_id
            WHERE l.status IN ('Borrowed', 'Overdue')
            GROUP BY l.loan_id
        ");

        DB::statement('DROP VIEW IF EXISTS v_books_complete');
        DB::statement("
            CREATE VIEW v_books_complete AS
            SELECT 
                b.book_id,
                b.isbn,
                b.title,
                c.category_name,
                p.publisher_name,
                GROUP_CONCAT(a.author_name SEPARATOR ', ') AS authors,
                b.publication_year,
                b.stock_total,
                b.stock_available,
                b.language
            FROM books b
            LEFT JOIN categories c ON b.category_id = c.category_id
            LEFT JOIN publishers p ON b.publisher_id = p.publisher_id
            LEFT JOIN book_authors ba ON b.book_id = ba.book_id
            LEFT JOIN authors a ON ba.author_id = a.author_id
            GROUP BY b.book_id
        ");

        DB::statement('DROP VIEW IF EXISTS v_member_statistics');
        DB::statement("
            CREATE VIEW v_member_statistics AS
            SELECT 
                m.member_id,
                m.member_code,
                m.full_name,
                m.member_type,
                COUNT(DISTINCT l.loan_id) AS total_loans,
                COALESCE(SUM(f.fine_amount), 0) AS total_fines,
                COALESCE(SUM(CASE WHEN f.payment_status = 'Unpaid' THEN f.fine_amount ELSE 0 END), 0) AS unpaid_fines
            FROM members m
            LEFT JOIN loans l ON m.member_id = l.member_id
            LEFT JOIN fines f ON m.member_id = f.member_id
            GROUP BY m.member_id
        ");
    }
};
