import 'dart:convert';

import 'package:flutter/material.dart';

import 'api.dart';
import 'result_page.dart';

const quizId = 1; // sementara, sampai ada endpoint daftar quiz

class QuizPage extends StatefulWidget {
  const QuizPage({super.key});

  @override
  State<QuizPage> createState() => _QuizPageState();
}

class _QuizPageState extends State<QuizPage> {
  String message = 'Belum mulai';
  bool loading = false;
  int? attemptId;
  List<dynamic> questions = [];
  Map<int, int> selected = {}; // question_id -> id opsi yang tersimpan

  // dipakai oleh ketiga request: kunci tombol, jalankan, tangani error
  Future<void> run(Future<void> Function() action) async {
    setState(() => loading = true);
    try {
      await action();
    } catch (e) {
      if (mounted) setState(() => message = 'Gagal: $e');
    } finally {
      if (mounted) setState(() => loading = false);
    }
  }

  // Langkah 5: mulai quiz
  Future<void> startQuiz() => run(() async {
    final res = await api('POST', '/quizzes/$quizId/attempts');
    final body = jsonDecode(res.body);
    if (!mounted) return;

    setState(() {
      if (res.statusCode == 201) {
        attemptId = body['data']['attempt_id'];
        questions = body['data']['questions'];
        selected = {};
        message = 'Attempt $attemptId: ${questions.length} soal';
      } else {
        message = '${res.statusCode}: ${body['message']}';
      }
    });
  });

  // Langkah 7: simpan jawaban
  Future<void> saveAnswer(int questionId, int optionId) => run(() async {
    final res = await api(
      'PUT',
      '/quiz-attempts/$attemptId/answers/$questionId',
      {'selected_option_id': optionId},
    );
    final body = jsonDecode(res.body);
    if (!mounted) return;

    setState(() {
      if (res.statusCode == 200) {
        selected[questionId] = optionId;
        message = 'Terjawab ${selected.length} dari ${questions.length}';
      } else {
        message = '${res.statusCode}: ${body['message']}';
      }
    });
  });

  // Langkah 8: kumpulkan
  Future<void> submitQuiz() => run(() async {
    final res = await api('POST', '/quiz-attempts/$attemptId/submit');
    final body = jsonDecode(res.body);
    if (!mounted) return;

    if (res.statusCode == 200) {
      Navigator.of(context).pushReplacement(
        MaterialPageRoute(
          builder: (_) => ResultPage(
            score: '${body['data']['score_percentage']}',
            passed: body['data']['is_passed'] == true,
          ),
        ),
      );
    } else {
      setState(() => message = '${res.statusCode}: ${body['message']}');
    }
  });

  // status dan tombol, selalu di paling atas daftar
  Widget buildHeader() {
    return Column(
      children: [
        Text(message),
        const SizedBox(height: 16),
        FilledButton(
          onPressed: loading ? null : startQuiz,
          child: Text(loading ? 'Memuat...' : 'Mulai Quiz'),
        ),
        const SizedBox(height: 16),
        if (questions.isNotEmpty) ...[
          FilledButton(
            // aktif hanya jika semua soal terjawab
            onPressed: !loading && selected.length == questions.length
                ? submitQuiz
                : null,
            child: const Text('Kumpulkan'),
          ),
          const SizedBox(height: 16),
        ],
      ],
    );
  }

  Widget buildQuestion(int number, Map<String, dynamic> item) {
    final snapshot = item['question_snapshot'];
    final List<dynamic> options = snapshot['options'];
    final int questionId = snapshot['question']['id'];

    return Card(
      margin: const EdgeInsets.only(bottom: 12),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              '$number. ${snapshot['question']['content']}',
              style: Theme.of(context).textTheme.titleMedium,
            ),
            const SizedBox(height: 8),
            for (final option in options)
              ListTile(
                leading: Text('${option['option_label']}'),
                title: Text('${option['content']}'),
                selected: selected[questionId] == option['id'],
                selectedTileColor: Theme.of(
                  context,
                ).colorScheme.primaryContainer,
                trailing: selected[questionId] == option['id']
                    ? const Icon(Icons.check_circle)
                    : null,
                onTap: loading
                    ? null
                    : () => saveAnswer(questionId, option['id']),
              ),
          ],
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Quiz')),
      body: Center(
        child: ConstrainedBox(
          constraints: const BoxConstraints(maxWidth: 600),
          child: ListView.builder(
            padding: const EdgeInsets.all(16),
            itemCount: questions.length + 1, // +1 untuk header
            itemBuilder: (context, index) {
              if (index == 0) return buildHeader();
              return buildQuestion(index, questions[index - 1]);
            },
          ),
        ),
      ),
    );
  }
}