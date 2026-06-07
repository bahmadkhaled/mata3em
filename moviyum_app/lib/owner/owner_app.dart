import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import '../core/api/api_providers.dart';
import '../core/theme/app_theme.dart';
import 'analytics/analytics_screen.dart';
import 'auth/login_screen.dart';
import 'branches/branches_screen.dart';
import 'dashboard/dashboard_screen.dart';
import 'menu/menu_screen.dart';
import 'qr/qr_screen.dart';

class OwnerApp extends ConsumerWidget {
  const OwnerApp({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final router = ref.watch(ownerRouterProvider);
    return MaterialApp.router(
      title: 'Mata3em Business',
      theme: ownerTheme,
      routerConfig: router,
      debugShowCheckedModeBanner: false,
    );
  }
}

final ownerRouterProvider = Provider<GoRouter>((ref) {
  return GoRouter(
    initialLocation: '/login',
    redirect: (context, state) async {
      final token = await ref.read(secureStorageProvider).getToken();
      final loggingIn = state.matchedLocation == '/login';
      if (token == null || token.isEmpty) {
        return loggingIn ? null : '/login';
      }
      if (loggingIn) return '/dashboard/home';
      return null;
    },
    routes: [
      GoRoute(
        path: '/login',
        builder: (_, __) => const LoginScreen(),
      ),
      StatefulShellRoute.indexedStack(
        builder: (context, state, navigationShell) =>
            DashboardShell(navigationShell: navigationShell),
        branches: [
          StatefulShellBranch(
            routes: [
              GoRoute(
                path: '/dashboard/home',
                builder: (_, __) => const DashboardHomeTab(),
              ),
            ],
          ),
          StatefulShellBranch(
            routes: [
              GoRoute(
                path: '/dashboard/menu',
                builder: (_, __) => const MenuTab(),
              ),
            ],
          ),
          StatefulShellBranch(
            routes: [
              GoRoute(
                path: '/dashboard/branches',
                builder: (_, __) => const BranchesTab(),
              ),
            ],
          ),
          StatefulShellBranch(
            routes: [
              GoRoute(
                path: '/dashboard/qr',
                builder: (_, __) => const QrTab(),
              ),
            ],
          ),
          StatefulShellBranch(
            routes: [
              GoRoute(
                path: '/dashboard/analytics',
                builder: (_, __) => const AnalyticsTab(),
              ),
            ],
          ),
        ],
      ),
    ],
  );
});
