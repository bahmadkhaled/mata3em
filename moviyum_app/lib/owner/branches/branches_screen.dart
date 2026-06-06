import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../core/models/branch.dart';
import '../../core/theme/app_theme.dart';
import '../../core/widgets/error_view.dart';
import '../menu/menu_provider.dart';
import 'branch_form.dart';
import 'branches_provider.dart';

class BranchesTab extends ConsumerWidget {
  const BranchesTab({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final asyncBranches = ref.watch(branchesNotifierProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Branches')),
      body: asyncBranches.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (e, _) => ErrorView(
          message: e.toString(),
          onRetry: () => ref.invalidate(branchesNotifierProvider),
        ),
        data: (branches) => RefreshIndicator(
          onRefresh: () =>
              ref.read(branchesNotifierProvider.notifier).refresh(),
          child: ListView.builder(
            padding: const EdgeInsets.all(16),
            itemCount: branches.length,
            itemBuilder: (context, i) => _BranchCard(branch: branches[i]),
          ),
        ),
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () => Navigator.push(
          context,
          MaterialPageRoute(
            builder: (_) => BranchFormScreen(
              onSave: (data) =>
                  ref.read(branchesNotifierProvider.notifier).create(data),
            ),
          ),
        ),
        child: const Icon(Icons.add),
      ),
    );
  }
}

class _BranchCard extends ConsumerWidget {
  const _BranchCard({required this.branch});

  final Branch branch;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    return Card(
      margin: const EdgeInsets.only(bottom: 12),
      child: ListTile(
        title: Text(branch.name, style: const TextStyle(fontWeight: FontWeight.bold)),
        subtitle: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            if (branch.phone != null) Text(branch.phone!),
            if (branch.address != null) Text(branch.address!),
            const SizedBox(height: 4),
            Chip(
              label: Text(branch.isOpenNow ? 'Open' : 'Closed'),
              backgroundColor:
                  branch.isOpenNow ? Colors.green.shade100 : Colors.red.shade100,
            ),
          ],
        ),
        isThreeLine: true,
        onTap: () {
          ref.read(selectedBranchIdProvider.notifier).select(branch.id);
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text('Selected ${branch.name} for menu editing')),
          );
        },
        onLongPress: () => _showMenu(context, ref),
      ),
    );
  }

  void _showMenu(BuildContext context, WidgetRef ref) {
    showModalBottomSheet(
      context: context,
      builder: (ctx) => SafeArea(
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            ListTile(
              leading: const Icon(Icons.edit),
              title: const Text('Edit'),
              onTap: () {
                Navigator.pop(ctx);
                Navigator.push(
                  context,
                  MaterialPageRoute(
                    builder: (_) => BranchFormScreen(
                      branch: branch,
                      onSave: (data) => ref
                          .read(branchesNotifierProvider.notifier)
                          .updateBranch(branch.id, data),
                    ),
                  ),
                );
              },
            ),
            ListTile(
              leading: Icon(
                branch.isActive ? Icons.pause : Icons.play_arrow,
              ),
              title: Text(branch.isActive ? 'Deactivate' : 'Activate'),
              onTap: () {
                Navigator.pop(ctx);
                ref
                    .read(branchesNotifierProvider.notifier)
                    .toggleActive(branch.id, !branch.isActive);
              },
            ),
            ListTile(
              leading: const Icon(Icons.delete, color: AppColors.error),
              title: const Text('Delete'),
              onTap: () {
                Navigator.pop(ctx);
                ref.read(branchesNotifierProvider.notifier).delete(branch.id);
              },
            ),
          ],
        ),
      ),
    );
  }
}
