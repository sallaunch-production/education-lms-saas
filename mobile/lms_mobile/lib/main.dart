import 'dart:convert';

import 'quiz_page.dart';

import 'package:flutter/material.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:http/http.dart' as http;

const baseUrl = 'http://localhost:8000/api'; // untuk Chrome

void main() => runApp(const MaterialApp(home: LoginPage()));

class LoginPage extends StatefulWidget {
  const LoginPage({super.key});

  @override
  State<LoginPage> createState() => _LoginPageState();
}

class _LoginPageState extends State<LoginPage> {
  final email = TextEditingController();
  final password = TextEditingController();
  String message = '';
  bool loading = false;

  Future<void> login() async {
    setState(() {
      loading = true;
      message = '';
    });
    String result;
    try {
      final res = await http
          .post(
            Uri.parse('$baseUrl/login'),
            headers: {
              'Accept': 'application/json',
              'Content-Type': 'application/json',
            },
            body: jsonEncode({
              'email': email.text.trim(),
              'password': password.text,
              'device_name': 'flutter',
            }),
          )
          .timeout(const Duration(seconds: 30));
      final body = jsonDecode(res.body);
      if (res.statusCode == 200) {
        await const FlutterSecureStorage().write(
          key: 'token',
          value: body['data']['token'],
        );
        // stop if the login page is no longer on screen
        if (!mounted) return;

        // go to the quiz page, replacing the login page
        Navigator.of(
          context,
        ).pushReplacement(MaterialPageRoute(builder: (_) => const QuizPage()));

        return; // done, skip the rest of the function
      } else {
        result = body['message'] ?? 'Gagal (${res.statusCode})';
      }
    } catch (e) {
      result = 'Tidak bisa terhubung: $e';
    }
    if (!mounted) return;
    setState(() {
      loading = false;
      message = result;
    });
  }

  @override
  void dispose() {
    email.dispose();
    password.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('LMS Siswa')),
      body: Center(
        child: SizedBox(
          width: 320,
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextField(
                controller: email,
                decoration: const InputDecoration(labelText: 'Email'),
                keyboardType: TextInputType.emailAddress,
              ),
              TextField(
                controller: password,
                decoration: const InputDecoration(labelText: 'Password'),
                obscureText: true,
              ),
              const SizedBox(height: 24),
              FilledButton(
                onPressed: loading ? null : login,
                child: Text(loading ? 'Memproses...' : 'Masuk'),
              ),
              const SizedBox(height: 16),
              Text(message),
            ],
          ),
        ),
      ),
    );
  }
}
