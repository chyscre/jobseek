<?php

namespace App\Controllers;

use Framework\Database;
use Framework\Validation;
use Framework\Session;
use Framework\Authorization;

class ListingController
    
{
    protected $db;

    public function __construct()
    {
        
        $config = require basePath('config/db.php');
        $this->db = new Database($config);

    }

    public function index() 
    {
        $listings = $this->db->query('SELECT * FROM listings ORDER BY created_at DESC')->fetchALL();

        loadView('listings/index', [
            'listings'         => $listings,
            'keywords'         => '',
            'location'         => '',
            'titleSuggestions' => $this->buildSuggestions(),
        ]);
    }

    public function create() 
    {
        loadView('listings/create');
    }

    public function show($params) 
    {
        $id = $params['id'] ?? '';
        $params = [
            'id' => $id
        ];
        $listing = $this->db->query('SELECT * FROM listings WHERE id = :id', $params)->fetch();

        if (!$listing) {
            ErrorController::notFound('Listing not found');
            return;
        }

        loadView('listings/show', [
            'listing' => $listing
        ]);
    }


/**
 * Store data in database
 * 
 * @return void
 */

    public function store() {

        $allowedFields = ['title', 'description', 'salary', 'tags', 'company', 'address', 'city', 'state', 'phone', 'email', 'requirements', 'benefits'];

        $newListingData = array_intersect_key($_POST, array_flip($allowedFields));

        $newListingData['user_id'] = Session::get('user') ['id'] ?? null;

        $newListingData = array_map('sanitize', $newListingData);

        $requiredFields = ['title', 'description', 'salary','email', 'city', 'state'];

        $errors = [];

        foreach ($requiredFields as $field) {
            if (empty($newListingData[$field]) || !Validation::string($newListingData[$field])) {
                $errors[$field] = ucfirst($field) . ' is required';
            }
        }
        if (!empty($errors)) {
            // Reload view with errors
            loadView('listings/create', [
                'errors' => $errors,
                'listing' => $newListingData
            ]);
        } else {
            // Submit data

            $fields = [];

            foreach ($newListingData as $field => $value) {
                $fields[] = $field;
        }
        $fields = implode(', ', $fields);

        $values = [];

        foreach ($newListingData as $field => $value) {
            // Convert empty strings to NULL
            if ($value === '') {
                $newListingData[$field] = null;
            }
            $values[] = ':' . $field;
        }

        $values = implode(', ', $values);

        $query = "INSERT INTO listings ({$fields}) VALUES ({$values})";

        $this->db->query($query, $newListingData);
        
        Session::setFlashMessage('success_message', 'Listing created successfully');

        redirect('/listings');

        }
    }

    /**
     * Delete a listing
     * 
     * @param array $params
     * @return void
     */
    public function destroy($params)
    {
        $id = $params['id'] ?? '';
        $params = [
            'id' => $id
        ];
        $listings = $this->db->query('SELECT * FROM listings WHERE id = :id', $params)->fetch();

        // Check if listing exists

        if (!$listings) {
            ErrorController::notFound('Listing not found');
            return;
        }

        // Authorization

        if (!Authorization::isOwner($listings->user_id)) {
            Session::setFlashMessage('error_message', 'You are not authorized to delete this listing');
            return redirect('/listings/' . $listings->id);
        }

        $this->db->query('DELETE FROM listings WHERE id = :id', $params);

        // Set flash message
        Session::setFlashMessage('success_message', 'Listing deleted successfully');

        redirect('/listings');
    }

    public function edit($params) 
    {
        $id = $params['id'] ?? '';
        $params = [
            'id' => $id
        ];
        $listing = $this->db->query('SELECT * FROM listings WHERE id = :id', $params)->fetch();

        if (!$listing) {
            ErrorController::notFound('Listing not found');
            return;
        }

        // Authorization
        if (!Authorization::isOwner($listing->user_id)) {
            Session::setFlashMessage('error_message', 'You are not authorized to edit this listing');
            return redirect('/listings/' . $listing->id);
        }

        loadView('listings/edit', [
            'listing' => $listing
        ]);
    }

    /**
     * Update listing
     * 
     * @param array $params
     * @return void
     */
    public function update($params)
    {
        $id = $params['id'] ?? '';
        $params = [
            'id' => $id
        ];
        $listing = $this->db->query('SELECT * FROM listings WHERE id = :id', $params)->fetch();

        if (!$listing) {
            ErrorController::notFound('Listing not found');
            return;
        }

        // Authorization
        if (!Authorization::isOwner($listing->user_id)) {
            Session::setFlashMessage('error_message', 'You are not authorized to update this listing');
            return redirect('/listings/' . $listing->id);
        }

        $allowedFields = ['title', 'description', 'salary', 'tags', 'company', 'address', 'city', 'state', 'phone', 'email', 'requirements', 'benefits'];

        $updatedValues = [];

        $updatedValues = array_intersect_key($_POST, array_flip($allowedFields));

        $updatedValues = array_map('sanitize', $updatedValues);

        $requiredFields = ['title', 'description', 'salary','email', 'city', 'state'];

        $errors = [];

        foreach ($requiredFields as $field) {
            if (empty($updatedValues[$field]) || !Validation::string($updatedValues[$field])) {
                $errors[$field] = ucfirst($field) . ' is required';
            }
        }

        if (!empty($errors)) {
            loadView('listings/edit', [
                'errors' => $errors,
                'listing' => $listing
            ]);
            exit;
        } else {
            // Update data
            $updateFields = [];

            foreach(array_keys($updatedValues) as $field) {
                $updateFields[] = "{$field} = :{$field}";
            }
            $updateFields = implode(', ', $updateFields);

            $updateQuery = "UPDATE listings SET {$updateFields} WHERE id = :id";

            $updatedValues['id'] = $id;

            $this->db->query($updateQuery,$updatedValues);

            Session::setFlashMessage('success_message', 'Listing updated successfully');

            redirect("/listings/{$id}");
        }
        
    }
    /**
     * Search listings
     * 
     * @return void
     */

    public function search()
    {
        $keywords = isset($_GET['keywords']) ? trim ($_GET['keywords']) : '';
        $location = isset($_GET['location']) ? trim ($_GET['location']) : '';

        $query = "SELECT * FROM listings WHERE (title LIKE :keywords OR description LIKE :keywords OR tags LIKE :keywords OR company LIKE :keywords) AND (city LIKE :location OR state LIKE :location)";

        $params = [
            'keywords' => "%{$keywords}%",
            'location' => "%{$location}%"
        ];

        $listings = $this->db->query($query, $params)->fetchAll();

        loadView('listings/index', [
            'listings'         => $listings,
            'keywords'         => $keywords,
            'location'         => $location,
            'titleSuggestions' => $this->buildSuggestions(),
        ]);
    }

    /**
     * Build varied keyword suggestions from titles, descriptions, requirements, tags
     */
    private function buildSuggestions(): array
    {
        $rows = $this->db->query(
            "SELECT title, description, requirements, tags FROM listings ORDER BY RAND() LIMIT 12"
        )->fetchAll();

        $suggestions = [];
        foreach ($rows as $row) {
            if (!empty($row->title)) {
                $suggestions[] = trim($row->title);
            }
            if (!empty($row->description)) {
                $words = preg_split('/\s+/', strip_tags($row->description));
                $words = array_filter($words, fn($w) => strlen($w) > 4);
                $slice = array_slice(array_values($words), 0, 3);
                if (count($slice) >= 2) $suggestions[] = implode(' ', $slice);
            }
            if (!empty($row->requirements)) {
                $words = preg_split('/[\s,]+/', strip_tags($row->requirements));
                $words = array_filter($words, fn($w) => strlen($w) > 3);
                $slice = array_slice(array_values($words), 0, 3);
                if (count($slice) >= 2) $suggestions[] = implode(' ', $slice);
            }
            if (!empty($row->tags)) {
                foreach (explode(',', $row->tags) as $tag) {
                    $tag = trim($tag);
                    if (strlen($tag) > 2) $suggestions[] = $tag;
                }
            }
        }

        $suggestions = array_unique($suggestions);
        shuffle($suggestions);
        return array_values(array_slice($suggestions, 0, 16));
    }
}
