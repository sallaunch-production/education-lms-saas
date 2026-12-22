FROM golang:1.24-alpine AS build
WORKDIR /src
COPY go.mod ./
RUN go mod download
COPY . .
RUN CGO_ENABLED=0 GOOS=linux go build -o /out/grading ./cmd/server \
    && chmod +x /out/grading

FROM alpine:3.20
WORKDIR /app
COPY --from=build /out/grading /app/grading
RUN chmod +x /app/grading
EXPOSE 8080
CMD ["/app/grading"]
