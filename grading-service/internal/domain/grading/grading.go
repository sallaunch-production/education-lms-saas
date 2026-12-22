package grading

import "strings"

type Request struct {
	SubmissionID   int64  `json:"submission_id"`
	QuestionID     int64  `json:"question_id"`
	Topic          string `json:"topic"`
	ExpectedAnswer string `json:"expected_answer"`
	StudentAnswer  string `json:"student_answer"`
}

type Result struct {
	SubmissionID int64  `json:"submission_id"`
	QuestionID   int64  `json:"question_id"`
	Topic        string `json:"topic"`
	IsCorrect    bool   `json:"is_correct"`
	Score        int    `json:"score"`
	Feedback     string `json:"feedback"`
}

func normalize(value string) string {
	return strings.Join(strings.Fields(strings.ToLower(strings.TrimSpace(value))), " ")
}

func Grade(request Request) Result {
	correct := normalize(request.StudentAnswer) == normalize(request.ExpectedAnswer)

	result := Result{
		SubmissionID: request.SubmissionID,
		QuestionID:   request.QuestionID,
		Topic:        request.Topic,
		IsCorrect:    correct,
		Score:        CalculateScore(correct),
	}

	if correct {
		result.Feedback = "Jawaban benar. Kerja bagus!"
	} else {
		result.Feedback = "Jawaban belum tepat. Coba tinjau kembali topik " + request.Topic + "."
	}

	return result
}
