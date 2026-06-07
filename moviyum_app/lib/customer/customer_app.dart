import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import '../core/theme/app_theme.dart';
import 'menu/menu_screen.dart';
import 'scan/scan_screen.dart';

class CustomerApp extends ConsumerWidget {
  const CustomerApp({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final router = ref.watch(customerRouterProvider);
    return MaterialApp.router(
      title: 'Mata3em Menu',
      theme: customerTheme,
      routerConfig: router,
      debugShowCheckedModeBanner: false,
    );
  }
}

final customerRouterProvider = Provider<GoRouter>((ref) {
  return GoRouter(
    initialLocation: '/scan',
    routes: [
      GoRoute(
        path: '/',
        redirect: (_, __) => '/scan',
      ),
      GoRoute(
        path: '/scan',
        builder: (_, __) => const ScanScreen(),
      ),
      GoRoute(
        path: '/menu/:token',
        builder: (_, state) {
          final token = state.pathParameters['token']!;
          return MenuScreen(token: token);
        },
      ),
    ],
  );
});
