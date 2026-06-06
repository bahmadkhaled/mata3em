import 'package:fl_chart/fl_chart.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../core/theme/app_theme.dart';
import '../../core/widgets/error_view.dart';
import '../../core/widgets/shimmer_box.dart';
import 'analytics_provider.dart';

class AnalyticsTab extends ConsumerWidget {
  const AnalyticsTab({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final range = ref.watch(analyticsRangeNotifierProvider);
    final asyncData = ref.watch(analyticsNotifierProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Analytics')),
      body: Column(
        children: [
          Padding(
            padding: const EdgeInsets.all(16),
            child: SegmentedButton<AnalyticsRange>(
              segments: const [
                ButtonSegment(
                  value: AnalyticsRange.sevenDays,
                  label: Text('7D'),
                ),
                ButtonSegment(
                  value: AnalyticsRange.thirtyDays,
                  label: Text('30D'),
                ),
                ButtonSegment(
                  value: AnalyticsRange.month,
                  label: Text('Month'),
                ),
              ],
              selected: {range},
              onSelectionChanged: (s) {
                ref
                    .read(analyticsRangeNotifierProvider.notifier)
                    .setRange(s.first);
                ref.invalidate(analyticsNotifierProvider);
              },
            ),
          ),
          Expanded(
            child: asyncData.when(
              loading: () => const _AnalyticsSkeleton(),
              error: (e, _) => ErrorView(
                message: e.toString(),
                onRetry: () =>
                    ref.read(analyticsNotifierProvider.notifier).refresh(),
              ),
              data: (summary) => RefreshIndicator(
                onRefresh: () =>
                    ref.read(analyticsNotifierProvider.notifier).refresh(),
                child: ListView(
                  padding: const EdgeInsets.all(16),
                  children: [
                    GridView.count(
                      crossAxisCount: 2,
                      shrinkWrap: true,
                      physics: const NeverScrollableScrollPhysics(),
                      mainAxisSpacing: 12,
                      crossAxisSpacing: 12,
                      childAspectRatio: 1.5,
                      children: [
                        _StatTile('Total Scans', summary.totalScans),
                        _StatTile('Menu Views', summary.menuViews),
                        _StatTile('WhatsApp', summary.whatsappClicks),
                        _StatTile(
                          'CTR',
                          '${summary.clickThroughRate.toStringAsFixed(1)}%',
                        ),
                      ],
                    ),
                    const SizedBox(height: 24),
                    SizedBox(
                      height: 220,
                      child: LineChart(
                        LineChartData(
                          gridData: const FlGridData(show: false),
                          titlesData: FlTitlesData(
                            bottomTitles: AxisTitles(
                              sideTitles: SideTitles(
                                showTitles: true,
                                getTitlesWidget: (value, meta) {
                                  final i = value.toInt();
                                  if (i < 0 ||
                                      i >= summary.chartData.length) {
                                    return const SizedBox.shrink();
                                  }
                                  final label = summary.chartData[i].date;
                                  return Text(
                                    label.length > 5
                                        ? label.substring(5)
                                        : label,
                                    style: const TextStyle(fontSize: 10),
                                  );
                                },
                              ),
                            ),
                            leftTitles: const AxisTitles(
                              sideTitles: SideTitles(showTitles: true),
                            ),
                            topTitles: const AxisTitles(),
                            rightTitles: const AxisTitles(),
                          ),
                          borderData: FlBorderData(show: false),
                          lineBarsData: [
                            LineChartBarData(
                              spots: summary.chartData
                                  .asMap()
                                  .entries
                                  .map(
                                    (e) => FlSpot(
                                      e.key.toDouble(),
                                      e.value.scans.toDouble(),
                                    ),
                                  )
                                  .toList(),
                              color: AppColors.primary,
                              barWidth: 3,
                              dotData: const FlDotData(show: true),
                            ),
                          ],
                        ),
                      ),
                    ),
                    const SizedBox(height: 24),
                    const Text(
                      'Top QR codes',
                      style: TextStyle(
                        fontWeight: FontWeight.bold,
                        fontSize: 18,
                      ),
                    ),
                    ...summary.topQrCodes.map((qr) {
                      final maxScans = summary.topQrCodes.isEmpty
                          ? 1
                          : summary.topQrCodes
                              .map((q) => q.scans)
                              .reduce((a, b) => a > b ? a : b);
                      return ListTile(
                        title: Text(qr.label),
                        subtitle: LinearProgressIndicator(
                          value: maxScans == 0 ? 0 : qr.scans / maxScans,
                          color: AppColors.primary,
                        ),
                        trailing: Text('${qr.scans}'),
                      );
                    }),
                  ],
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }
}

class _StatTile extends StatelessWidget {
  const _StatTile(this.label, this.value);

  final String label;
  final Object value;

  @override
  Widget build(BuildContext context) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              value.toString(),
              style: const TextStyle(
                fontSize: 24,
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

class _AnalyticsSkeleton extends StatelessWidget {
  const _AnalyticsSkeleton();

  @override
  Widget build(BuildContext context) {
    return const Padding(
      padding: EdgeInsets.all(16),
      child: Column(
        children: [
          Row(
            children: [
              Expanded(child: ShimmerBox(width: double.infinity, height: 80)),
              SizedBox(width: 12),
              Expanded(child: ShimmerBox(width: double.infinity, height: 80)),
            ],
          ),
          SizedBox(height: 24),
          ShimmerBox(width: double.infinity, height: 200),
        ],
      ),
    );
  }
}
