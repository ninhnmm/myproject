<?php
// controllers/c_search.php
include_once 'models/m_book.php';
include_once 'models/m_subject.php';

$act = $_GET['act'] ?? 'search';

switch ($act) {
    case 'search':
        $keyword = $_GET['keyword'] ?? '';
        $category = $_GET['category'] ?? '';
        $sortBy = $_GET['sort'] ?? 'newest';
        $page = (int)($_GET['page'] ?? 1);
        $limit = 12;
        $offset = ($page - 1) * $limit;
        
        $searchResults = book_search($keyword, $category, $sortBy, $limit, $offset);
        $totalResults = book_countSearch($keyword, $category);
        $totalPages = ceil($totalResults / $limit);
        
        $subjectList = subject_getAll();
        
        $suggestedBooks = [];
        if (empty($searchResults)) {
            $suggestedBooks = book_getRandomBooks(8);
        }
        
        include_once 'views/v_header.php';
        include_once 'views/v_search_results.php';
        include_once 'views/v_footer.php';
        break;
        
    case 'ajax_suggest':
        header('Content-Type: application/json');
        
        $keyword = $_GET['q'] ?? '';
        if (strlen($keyword) >= 2) {
            $suggestions = book_search($keyword, '', 'newest', 5, 0);
            echo json_encode(array_column($suggestions, 'TuaSach'));
        } else {
            echo json_encode([]);
        }
        break;
        
    default:
        header("Location: ?mod=page&act=home");
        break;
}
?>