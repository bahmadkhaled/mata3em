import 'dart:ui' as ui;

import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:gal/gal.dart';
import 'package:qr_flutter/qr_flutter.dart';

import '../../core/theme/app_theme.dart';
import '../../core/widgets/error_view.dart';
import '../branches/branches_provider.dart';
import 'qr_card.dart';
import 'qr_provider.dart';

class QrTab extends ConsumerStatefulWidget {
  const QrTab({super.key});

  @override
  ConsumerState<QrTab> createState() => _QrTabState();
}

class _QrTabState extends ConsumerState<QrTab> {
  final _labelController = TextEditingController();
  @override
  void dispose() {
    _labelController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final branchesAsync = ref.watch(branchesNotifierProvider);
    final branchId = ref.watch(qrBranchIdProvider);
    final qrAsync = ref.watch(qrNotifierProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('QR Codes')),
      body: Column(
        children: [
          Padding(
            padding: const EdgeInsets.all(16),
            child: branchesAsync.when(
              loading: () => const LinearProgressIndicator(),
              error: (_, __) => const Text('Failed to load branches'),
              data: (branches) {
                if (branches.isEmpty) {
                  return const Text('Create a branch first');
                }
                return DropdownButtonFormField<int>(
                  value: branchId ?? branches.first.id,
                  decoration: const InputDecoration(labelText: 'Branch'),
                  items: branches
                      .map(
                        (b) => DropdownMenuItem(
                          value: b.id,
                          child: Text(b.name),
                        ),
                      )
                      .toList(),
                  onChanged: (id) {
                    if (id == null) return;
                    ref.read(qrBranchIdProvider.notifier).select(id);
                    ref.read(qrNotifierProvider.notifier).loadForBranch(id);
                  },
                );
              },
            ),
          ),
          Expanded(
            child: qrAsync.when(
              loading: () =>
                  const Center(child: CircularProgressIndicator()),
              error: (e, _) => ErrorView(message: e.toString()),
              data: (codes) => ListView.builder(
                padding: const EdgeInsets.symmetric(horizontal: 16),
                itemCount: codes.length,
                itemBuilder: (context, i) => QrCard(
                  qrCode: codes[i],
                  onDownload: () => _downloadQr(codes[i].menuUrl),
                ),
              ),
            ),
          ),
          Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              children: [
                TextField(
                  controller: _labelController,
                  decoration: const InputDecoration(
                    labelText: 'Label (e.g. Table 1)',
                  ),
                ),
                const SizedBox(height: 12),
                ElevatedButton(
                  onPressed: branchId == null ? null : _generateQr,
                  child: const Text('Generate QR'),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Future<void> _generateQr() async {
    final branchId = ref.read(qrBranchIdProvider);
    if (branchId == null) return;
    final label = _labelController.text.trim();
    if (label.isEmpty) return;
    await ref.read(qrNotifierProvider.notifier).create(label, branchId);
    _labelController.clear();
  }

  Future<void> _downloadQr(String data) async {
    final painter = QrPainter(
      data: data,
      version: QrVersions.auto,
      eyeStyle: const QrEyeStyle(color: AppColors.primary),
    );
    final image = await painter.toImage(512);
    final byteData = await image.toByteData(format: ui.ImageByteFormat.png);
    if (byteData == null) return;
    await Gal.putImageBytes(byteData.buffer.asUint8List());
    if (mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('QR saved to gallery')),
      );
    }
  }
}
