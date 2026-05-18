<?php

namespace App\Controllers;

use Framework\Database;

class HomeController
    
{
    protected $db;

    public function __construct()
    {
        
        $config = require basePath('config/db.php');
        $this->db = new Database($config);

    }

    public function index() 
    {
        $listings = $this->db->query('SELECT * FROM listings ORDER BY created_at LIMIT 6')->fetchALL();

        // Pull varied keywords from titles, descriptions, requirements, tags
        $keywordRows = $this->db->query(
            "SELECT title, description, requirements, tags FROM listings ORDER BY RAND() LIMIT 12"
        )->fetchAll();

        $suggestions = [];
        foreach ($keywordRows as $row) {
            // Always add the title
            if (!empty($row->title)) {
                $suggestions[] = trim($row->title);
            }
            // Pull 2–4 meaningful words from description
            if (!empty($row->description)) {
                $words = preg_split('/\s+/', strip_tags($row->description));
                $words = array_filter($words, fn($w) => strlen($w) > 4);
                $slice = array_slice(array_values($words), 0, 3);
                if (count($slice) >= 2) {
                    $suggestions[] = implode(' ', $slice);
                }
            }
            // Pull a short phrase from requirements
            if (!empty($row->requirements)) {
                $words = preg_split('/[\s,]+/', strip_tags($row->requirements));
                $words = array_filter($words, fn($w) => strlen($w) > 3);
                $slice = array_slice(array_values($words), 0, 3);
                if (count($slice) >= 2) {
                    $suggestions[] = implode(' ', $slice);
                }
            }
            // Individual tags
            if (!empty($row->tags)) {
                foreach (explode(',', $row->tags) as $tag) {
                    $tag = trim($tag);
                    if (strlen($tag) > 2) $suggestions[] = $tag;
                }
            }
        }

        // Deduplicate, shuffle, cap at 16
        $suggestions = array_unique($suggestions);
        shuffle($suggestions);
        $titleSuggestions = array_values(array_slice($suggestions, 0, 16));

        loadView('home', [
            'listings'         => $listings,
            'titleSuggestions' => $titleSuggestions,
        ]);
    }
}