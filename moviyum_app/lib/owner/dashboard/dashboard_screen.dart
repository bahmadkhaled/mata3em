import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import '../../core/theme/app_theme.dart';
import '../../core/widgets/error_view.dart';
import '../../core/widgets/shimmer_box.dart';
import 'dashboard_provider.dart';

class DashboardShell extends StatelessWidget {
  const DashboardShell({super.key, required this.navigationShell});

  final StatefulNavigationShell navigationShell;

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: navigationShell,
      bottomNavigationBar: NavigationBar(
        selectedIndex: navigationShell.currentIndex,
        onDestinationSelected: navigationShell.goBranch,
        destinations: const [
          NavigationDestination(icon: Icon(Icons.home_outlined), selectedIcon: Icon(Icons.home), label: 'Home'),
          NavigationDestination(icon: Icon(Icons.restaurant_menu_outlined), selectedIcon: Icon(Icons.restaurant_menu), label: 'Menu'),
          NavigationDestination(icon: Icon(Icons.store_outlined), selectedIcon: Icon(Icons.store), label: 'Branches'),
          NavigationDestination(icon: Icon(Icons.qr_code_outlined), selectedIcon: Icon(Icons.qr_code), label: 'QR'),
          NavigationDestination(icon: Icon(Icons.bar_chart_outlined), selectedIcon: Icon(Icons.bar_chart), label: 'Analytics'),
        ],
      ),
    );
  }
}

class DashboardHomeTab extends ConsumerWidget {
  const DashboardHomeTab({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final asyncSummary = ref.watch(dashboardNotifierProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Dashboard')),
      body: asyncSummary.when(
        loading: () => const _DashboardSkeleton(),
        error: (e, _) => ErrorView(
          message: e.toString(),
          onRetry: () => ref.invalidate(dashboardNotifierProvider),
        ),
        data: (summary) => RefreshIndicator(
          onRefresh: () => ref.read(dashboardNotifierProvider.notifier).refresh(),
          child: ListView(
            padding: const EdgeInsets.all(16),
            children: [
              Text(
                'Good morning, ${summary.restaurantName ?? 'there'} 👋',
                style: Theme.of(context).textTheme.headlineSmall?.copyWith(
                      fontWeight: FontWeight.bold,
                      color: AppColors.secondary,
                    ),
              ),
              const SizedBox(height: 20),
              GridView.count(
                crossAxisCount: 2,
                shrinkWrap: true,
                physics: const NeverScrollableScrollPhysics(),
                mainAxisSpacing: 12,
                crossAxisSpacing: 12,
                childAspectRatio: 1.4,
                children: [
                  _StatCard(
                    label: 'Branches',
                    value: summary.branches.toString(),
                    icon: Icons.store,
                  ),
                  _StatCard(
                    label: 'Items',
                    value: summary.items.toString(),
                    icon: Icons.restaurant_menu,
                  ),
                  _StatCard(
                    label: 'QR Codes',
                    value: summary.qrCodes.toString(),
                    icon: Icons.qr_code,
                  ),
                  _StatCard(
                    label: 'Scans Today',
                    value: summary.scansToday.toString(),
                    icon: Icons.visibility,
                  ),
                ],
              ),
              const SizedBox(height: 24),
              Text(
                'Items: ${summary.itemsUsed} / ${summary.itemsLimit}',
                style: const TextStyle(fontWeight: FontWeight.w600),
              ),
              const SizedBox(height: 8),
              LinearProgressIndicator(
                value: summary.itemsLimit == 0
                    ? 0
                    : summary.itemsUsed / summary.itemsLimit,
                color: AppColors.primary,
                backgroundColor: Colors.grey.shade200,
                minHeight: 8,
                borderRadius: BorderRadius.circular(4),
              ),
              const SizedBox(height: 24),
              Wrap(
                spacing: 8,
                runSpacing: 8,
                children: [
                  _QuickAction(
                    label: '+ Add Item',
                    onTap: () => context.go('/dashboard/menu'),
                  ),
                  _QuickAction(
                    label: '+ New QR',
                    onTap: () => context.go('/dashboard/qr'),
                  ),
                  _QuickAction(
                    label: 'View Analytics',
                    onTap: () => context.go('/dashboard/analytics'),
                  ),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }
}

class _StatCard extends StatelessWidget {
  const _StatCard({
    required this.label,
    required this.value,
    required this.icon,
  });

  final String label;
  final String value;
  final IconData icon;

  @override
  Widget build(BuildContext context) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Icon(icon, color: AppColors.primary),
            const Spacer(),
            Text(
              value,
              style: const TextStyle(
                fontSize: 28,
                fontWeight: FontWeight.bold,
                color: AppColors.primary,
              ),
            ),
            Text(label, style: TextStyle(color: Colors.grey.shade600)),
          ],
        ),
      ),
    );
  }
}

class _QuickAction extends StatelessWidget {
  const _QuickAction({required this.label, required this.onTap});

  final String label;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    return OutlinedButton(onPressed: onTap, child: Text(label));
  }
}

class _DashboardSkeleton extends StatelessWidget {
  const _DashboardSkeleton();

  @override
  Widget build(BuildContext context) {
    return const Padding(
      padding: EdgeInsets.all(16),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          ShimmerBox(width: 240, height: 28),
          SizedBox(height: 24),
          Row(
            children: [
              Expanded(child: ShimmerBox(width: double.infinity, height: 100)),
              SizedBox(width: 12),
              Expanded(child: ShimmerBox(width: double.infinity, height: 100)),
            ],
          ),
          SizedBox(height: 12),
          Row(
            children: [
              Expanded(child: ShimmerBox(width: double.infinity, height: 100)),
              SizedBox(width: 12),
              Expanded(child: ShimmerBox(width: double.infinity, height: 100)),
            ],
          ),
        ],
      ),
    );
  }
}
