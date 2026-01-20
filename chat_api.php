<?php
session_start();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$user_message = strtolower(trim($data['message'] ?? ''));

// Initialize chat history in session
if (!isset($_SESSION['chat_history'])) {
    $_SESSION['chat_history'] = [
        ['role' => 'system', 'content' => 'You are a helpful career assistant. Greet the user and give advice about jobs, resumes, interviews, and career guidance.']
    ];
}

// Add user message to chat history
if (!empty($user_message)) {
    $_SESSION['chat_history'][] = ['role' => 'user', 'content' => $user_message];
}


// Sample questions and answers

$qa = [
    "hello" => "Hello! Welcome to Miracle Path Finder. How can I assist you with your career today?",
    "how to improve my resume" => "Make sure your resume highlights your skills, experiences, and achievements. Tailor it for each job you apply to.",
    "tips for interview" => "Research the company, practice common interview questions, dress professionally, and maintain confident body language.",
    "what jobs are available" => "You can check the latest job posts on our homepage. We regularly update with full-time and part-time opportunities.",
    "how to apply for a job" => "Click on the job post you are interested in, then follow the application instructions. You may need to submit your resume and cover letter.",
    "how to create a strong cover letter" => "Your cover letter should explain why you are the perfect fit for the role, highlight relevant achievements, and be concise.",
    "can you give me career advice" => "Absolutely! Focus on your strengths, continuously learn new skills, network with professionals, and stay consistent in your job search.",
    "how to prepare for a coding interview" => "Practice common coding problems, understand data structures and algorithms, and mock interview yourself or with friends.",
    "how to negotiate salary" => "Research the market rate, be confident in your value, and present your achievements clearly when discussing compensation.",
    "thank you" => "You're welcome! I'm here to help. Feel free to ask any other career-related questions."
];


// Find matching answer

$reply = "Sorry, I cannot respond now. Please ask a different question.";
foreach ($qa as $question => $answer) {
    if (strpos($user_message, $question) !== false) {
        $reply = $answer;
        break;
    }
}

// Add bot reply to session history
$_SESSION['chat_history'][] = ['role' => 'assistant', 'content' => $reply];

// Return bot reply to frontend
echo json_encode(['reply' => $reply]);
