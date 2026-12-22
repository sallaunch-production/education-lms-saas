package grading

import "testing"

func TestGradeCorrectAnswer(t *testing.T) {
	result := Grade(Request{
		SubmissionID:  1,
		QuestionID:     10,
		Topic:          "Programming",
		ExpectedAnswer: "A",
		StudentAnswer:  "a",
	})

	if !result.IsCorrect {
		t.Fatal("expected answer to be correct")
	}
	if result.Score != 100 {
		t.Fatalf("excpected score 100, got %d", result.Score)
	}

}

func TestGradeWrongAnswer(t *testing.T) {
	result := Grade(Request{
		SubmissionID:  1,
		QuestionID:     10,
		Topic:          "Programming",
		ExpectedAnswer: "A",
		StudentAnswer:  "B",
	})

	if result.IsCorrect {
		t.Fatal("expected answer to be incorrect")
	}

	if result.Score != 0 {
		t.Fatalf("expected score 0, got %d", result.Score)
	}

}
