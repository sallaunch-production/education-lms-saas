import 'package:flutter/material.dart';

import 'quiz_page.dart';

class ResultPage extends StatelessWidget {
    const ResultPage({super.key, required this.score, required this.passed});

    final String score;
    final bool passed;

    @override
    Widget build(BuildContext context) {
    return Scaffold(
        appBar: AppBar(title: const Text('Hasil')),
        body: Center(
        child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
            Text('Skor: $score', style: const TextStyle(fontSize: 32)),
            Text(passed ? 'Lulus' : 'Belum lulus'),
            const SizedBox(height: 16),
            FilledButton(
                onPressed: () => Navigator.of(context).pushReplacement(
                MaterialPageRoute(builder: (_) => const QuizPage()),
                ),
                child: const Text('Kembali ke quiz'),
            ),
            ],
            ),
        ),
    );
    }
}