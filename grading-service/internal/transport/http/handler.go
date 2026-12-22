
package http

import (
	"encoding/json"
	"io"
	nethttp "net/http"

	"lms-grading-service/internal/domain/grading"
)

func NewRouter() nethttp.Handler {
	mux := nethttp.NewServeMux()

	mux.HandleFunc("GET /health", func(w nethttp.ResponseWriter, r *nethttp.Request) {
		writeJSON(w, nethttp.StatusOK, map[string]string{
			"status": "ok",
		})
	})

	mux.HandleFunc("POST /api/v1/grade", gradeHandler)

	return mux
}

func gradeHandler(w nethttp.ResponseWriter, r *nethttp.Request) {
	r.Body = nethttp.MaxBytesReader(w, r.Body, 1<<20)

	var req grading.Request

	decoder := json.NewDecoder(r.Body)
	decoder.DisallowUnknownFields()

	if err := decoder.Decode(&req); err != nil {
		writeJSON(w, nethttp.StatusBadRequest, map[string]string{
			"error": "invalid JSON request",
		})
		return
	}

	// Reject multiple JSON values in one request.
	if err := decoder.Decode(&struct{}{}); err != io.EOF {
		writeJSON(w, nethttp.StatusBadRequest, map[string]string{
			"error": "request must contain only one JSON object",
		})
		return
	}

	if req.SubmissionID <= 0 || req.QuestionID <= 0 {
		writeJSON(w, nethttp.StatusUnprocessableEntity, map[string]string{
			"error": "submission_id and question_id must be positive integers",
		})
		return
	}

	if req.ExpectedAnswer == "" || req.StudentAnswer == "" {
		writeJSON(w, nethttp.StatusUnprocessableEntity, map[string]string{
			"error": "expected_answer and student_answer are required",
		})
		return
	}

	result := grading.Grade(req)

	writeJSON(w, nethttp.StatusOK, result)
}

func writeJSON(w nethttp.ResponseWriter, status int, data any) {
	w.Header().Set("Content-Type", "application/json")
	w.WriteHeader(status)

	_ = json.NewEncoder(w).Encode(data)
}
