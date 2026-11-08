<?php
require_once 'config.php';
require_once 'openai.php';

/**
 * Get all categories with optional level filter
 * 
 * @param string|null $level Level filter (junior, middle, senior, additional, sql, ux_dx)
 * @return array List of categories
 */
function getCategories($level = null) {
    $pdo = getDbConnection();
    
    $query = "
        SELECT c.*, 
               (SELECT COUNT(*) FROM questions WHERE category_id = c.id) AS question_count
        FROM categories c
        WHERE 1=1
    ";
    $params = [];
    
    if ($level) {
        $query .= " AND c.level = ?";
        $params[] = $level;
    }
    
    $query .= " ORDER BY c.level, c.display_order";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Get a specific category by ID
 * 
 * @param int $categoryId Category ID
 * @return array|false Category data or false if not found
 */
function getCategory($categoryId) {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare("
        SELECT c.*, 
               (SELECT COUNT(*) FROM questions WHERE category_id = c.id) AS question_count
        FROM categories c
        WHERE c.id = ?
    ");
    $stmt->execute([$categoryId]);
    return $stmt->fetch();
}

/**
 * Get questions for a category
 * 
 * @param int $categoryId Category ID
 * @param string|null $type Question type filter (theoretical, practical)
 * @return array List of questions
 */
function getCategoryQuestions($categoryId, $type = null) {
    $pdo = getDbConnection();
    
    $query = "SELECT * FROM questions WHERE category_id = ?";
    $params = [$categoryId];
    
    if ($type) {
        $query .= " AND type = ?";
        $params[] = $type;
    }
    
    $query .= " ORDER BY id";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Get a specific question by ID
 * 
 * @param int $questionId Question ID
 * @return array|false Question data or false if not found
 */
function getQuestion($questionId) {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare("
        SELECT q.*, c.name AS category_name, c.level AS category_level
        FROM questions q
        JOIN categories c ON q.category_id = c.id
        WHERE q.id = ?
    ");
    $stmt->execute([$questionId]);
    return $stmt->fetch();
}

/**
 * Get or create a user knowledge entry for a question
 * 
 * @param int $userId User ID
 * @param int $questionId Question ID
 * @return array User knowledge entry
 */
function getUserKnowledge($userId, $questionId) {
    $pdo = getDbConnection();
    
    // Check if entry exists
    $stmt = $pdo->prepare("SELECT * FROM user_knowledge WHERE user_id = ? AND question_id = ?");
    $stmt->execute([$userId, $questionId]);
    $knowledge = $stmt->fetch();
    
    if ($knowledge) {
        return $knowledge;
    }
    
    if (defined('CT_DEMO') && CT_DEMO) {
        return ['id'=>null,'user_id'=>$userId,'question_id'=>$questionId,'status'=>'in_progress','theoretical_content'=>null,'practical_question'=>null,'user_answer'=>null,'ai_feedback'=>null];
    }
    // Create new entry
    $stmt = $pdo->prepare("INSERT INTO user_knowledge (user_id, question_id, status) VALUES (?, ?, 'in_progress')");
    $stmt->execute([$userId, $questionId]);
    
    // Get the new entry
    $stmt = $pdo->prepare("SELECT * FROM user_knowledge WHERE user_id = ? AND question_id = ?");
    $stmt->execute([$userId, $questionId]);
    return $stmt->fetch();
}

/**
 * Save theoretical content to user knowledge
 * 
 * @param int $userId User ID
 * @param int $questionId Question ID
 * @param string $content Theoretical content
 * @return bool Success status
 */
function saveTheoreticalContent($userId, $questionId, $content) {
    $pdo = getDbConnection();
    
    // Get or create knowledge entry
    $knowledge = getUserKnowledge($userId, $questionId);
    
    // Update theoretical content
    $stmt = $pdo->prepare("
        UPDATE user_knowledge 
        SET theoretical_content = ?, 
            status = 'passed', 
            updated_at = NOW() 
        WHERE id = ?
    ");
    return $stmt->execute([$content, $knowledge['id']]);
}

/**
 * Save practical answer to user knowledge
 * 
 * @param int $userId User ID
 * @param int $questionId Question ID
 * @param string $answer Practical answer
 * @param string $feedback Feedback on the answer
 * @param string $status Status (passed, failed)
 * @return bool Success status
 */
function savePracticalAnswer($userId, $questionId, $answer, $feedback, $status) {
    if (!in_array($status, ['passed','failed'], true) || !is_string($answer) || strlen($answer)>20000 || !is_string($feedback) || strlen($feedback)>20000) return false;
    $pdo = getDbConnection();
    
    // Get or create knowledge entry
    $knowledge = getUserKnowledge($userId, $questionId);
    
    // Update practical answer
    $stmt = $pdo->prepare("
        UPDATE user_knowledge 
        SET user_answer = ?, 
            ai_feedback = ?, 
            status = ?, 
            updated_at = NOW() 
        WHERE id = ?
    ");
    return $stmt->execute([$answer, $feedback, $status, $knowledge['id']]);
}

/**
 * Get user knowledge entries
 * 
 * @param int $userId User ID
 * @param string|null $status Status filter (in_progress, passed, failed)
 * @return array List of knowledge entries
 */
function getUserKnowledgeEntries($userId, $status = null) {
    $pdo = getDbConnection();
    
    $query = "
        SELECT uk.*, q.title, q.type, c.name AS category_name, c.level AS category_level
        FROM user_knowledge uk
        JOIN questions q ON uk.question_id = q.id
        JOIN categories c ON q.category_id = c.id
        WHERE uk.user_id = ?
    ";
    $params = [$userId];
    
    if ($status) {
        $query .= " AND uk.status = ?";
        $params[] = $status;
    }
    
    $query .= " ORDER BY uk.updated_at DESC";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Get a specific user knowledge entry by ID
 * 
 * @param int $knowledgeId Knowledge entry ID
 * @param int $userId User ID (for security check)
 * @return array|false Knowledge entry or false if not found
 */
function getUserKnowledgeEntry($knowledgeId, $userId) {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare("
        SELECT uk.*, q.title, q.type, c.name AS category_name, c.level AS category_level
        FROM user_knowledge uk
        JOIN questions q ON uk.question_id = q.id
        JOIN categories c ON q.category_id = c.id
        WHERE uk.id = ? AND uk.user_id = ?
    ");
    $stmt->execute([$knowledgeId, $userId]);
    return $stmt->fetch();
}

/**
 * Get user progress statistics
 * 
 * @param int $userId User ID
 * @return array Progress statistics
 */
function getUserProgress($userId) {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(DISTINCT uk.question_id) AS total_questions,
            SUM(CASE WHEN uk.status = 'passed' THEN 1 ELSE 0 END) AS passed_questions,
            COUNT(DISTINCT CASE WHEN uk.theoretical_content IS NOT NULL THEN uk.question_id END) AS theoretical_questions,
            COUNT(DISTINCT CASE WHEN uk.practical_question IS NOT NULL THEN uk.question_id END) AS practical_questions
        FROM user_knowledge uk
        WHERE uk.user_id = ?
    ");
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

/**
 * Get theoretical explanation for a question
 * 
 * @param int $questionId Question ID
 * @return string|false Explanation or false on error
 */
function getExplanation($questionId) {
    $question = getQuestion($questionId);
    
    if (!$question) {
        return false;
    }
    
    return getTheoreticalExplanation($question['title']);
}

/**
 * Evaluate a practical answer
 * 
 * @param int $questionId Question ID
 * @param string $answer User's answer
 * @return array|false Evaluation result or false on error
 */
function evaluateAnswer($questionId, $answer) {
    $question = getQuestion($questionId);
    
    if (!$question) {
        return false;
    }
    
    return evaluatePracticalAnswer($question['title'], $answer);
}
?>