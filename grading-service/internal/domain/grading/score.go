package grading

// Calculate Score returns 100 for a correct answer and 0 otherwise.
func CalculateScore(correct bool) int {
	if correct {
		return 100
	}

	return 0

}
