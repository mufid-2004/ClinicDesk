<?php
/*
 Paginator class - handles pagination logic
Used in all listing pages like users, appointments, etc.
 Mufid Shehada  120220424
 */

class Paginator {

    private $totalItems;
    private $perPage;
    private $currentPage;

    // constructor takes total records, records per page, and current page number
    public function __construct($totalItems, $perPage, $currentPage) {
        $this->totalItems  = $totalItems;
        $this->perPage     = $perPage;

        // make sure page is at least 1
        if ($currentPage < 1) {
            $currentPage = 1;
        }
        $this->currentPage = $currentPage;
    }

    // calculate the OFFSET value for the SQL query
    // for example page 3 with 10 per page = offset 20
    public function offset() {
        return ($this->currentPage - 1) * $this->perPage;
    }

    // calculate how many pages we need in total
    public function totalPages() {
        return (int) ceil($this->totalItems / $this->perPage);
    }

    // check if there is a previous page
    public function hasPrev() {
        return $this->currentPage > 1;
    }

    // check if there is a next page
    public function hasNext() {
        return $this->currentPage < $this->totalPages();
    }

    // return the current page number
    public function currentPage() {
        return $this->currentPage;
    }
}