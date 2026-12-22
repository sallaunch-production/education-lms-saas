package main

import (
	"log"
	"net/http"
	"os"

	transport "lms-grading-service/internal/transport/http"
)

func main() {
	port := os.Getenv("PORT")
	if port == "" {
		port = "8085" // 8080 used oracle cloud, 8085 used by lms-grading-service
	}

	log.Printf("grading service listening on :%s", port)

	log.Fatal(http.ListenAndServe(":"+port, transport.NewRouter()))
}
