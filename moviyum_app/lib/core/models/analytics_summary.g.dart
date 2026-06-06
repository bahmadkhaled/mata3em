// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'analytics_summary.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

_$AnalyticsSummaryImpl _$$AnalyticsSummaryImplFromJson(
  Map<String, dynamic> json,
) => _$AnalyticsSummaryImpl(
  totalScans: (json['total_scans'] as num?)?.toInt() ?? 0,
  menuViews: (json['menu_views'] as num?)?.toInt() ?? 0,
  whatsappClicks: (json['whatsapp_clicks'] as num?)?.toInt() ?? 0,
  clickThroughRate: (json['click_through_rate'] as num?)?.toDouble() ?? 0.0,
  chartData:
      (json['chart_data'] as List<dynamic>?)
          ?.map((e) => AnalyticsDataPoint.fromJson(e as Map<String, dynamic>))
          .toList() ??
      const [],
  topQrCodes:
      (json['top_qr_codes'] as List<dynamic>?)
          ?.map((e) => TopQrCode.fromJson(e as Map<String, dynamic>))
          .toList() ??
      const [],
);

Map<String, dynamic> _$$AnalyticsSummaryImplToJson(
  _$AnalyticsSummaryImpl instance,
) => <String, dynamic>{
  'total_scans': instance.totalScans,
  'menu_views': instance.menuViews,
  'whatsapp_clicks': instance.whatsappClicks,
  'click_through_rate': instance.clickThroughRate,
  'chart_data': instance.chartData.map((e) => e.toJson()).toList(),
  'top_qr_codes': instance.topQrCodes.map((e) => e.toJson()).toList(),
};

_$AnalyticsDataPointImpl _$$AnalyticsDataPointImplFromJson(
  Map<String, dynamic> json,
) => _$AnalyticsDataPointImpl(
  date: json['date'] as String,
  scans: (json['scans'] as num?)?.toInt() ?? 0,
);

Map<String, dynamic> _$$AnalyticsDataPointImplToJson(
  _$AnalyticsDataPointImpl instance,
) => <String, dynamic>{'date': instance.date, 'scans': instance.scans};

_$TopQrCodeImpl _$$TopQrCodeImplFromJson(Map<String, dynamic> json) =>
    _$TopQrCodeImpl(
      label: json['label'] as String,
      scans: (json['scans'] as num?)?.toInt() ?? 0,
    );

Map<String, dynamic> _$$TopQrCodeImplToJson(_$TopQrCodeImpl instance) =>
    <String, dynamic>{'label': instance.label, 'scans': instance.scans};

_$DashboardSummaryImpl _$$DashboardSummaryImplFromJson(
  Map<String, dynamic> json,
) => _$DashboardSummaryImpl(
  branches: (json['branches'] as num?)?.toInt() ?? 0,
  items: (json['items'] as num?)?.toInt() ?? 0,
  qrCodes: (json['qr_codes'] as num?)?.toInt() ?? 0,
  scansToday: (json['scans_today'] as num?)?.toInt() ?? 0,
  itemsUsed: (json['items_used'] as num?)?.toInt() ?? 0,
  itemsLimit: (json['items_limit'] as num?)?.toInt() ?? 100,
  restaurantName: json['restaurant_name'] as String?,
);

Map<String, dynamic> _$$DashboardSummaryImplToJson(
  _$DashboardSummaryImpl instance,
) => <String, dynamic>{
  'branches': instance.branches,
  'items': instance.items,
  'qr_codes': instance.qrCodes,
  'scans_today': instance.scansToday,
  'items_used': instance.itemsUsed,
  'items_limit': instance.itemsLimit,
  'restaurant_name': instance.restaurantName,
};

_$PublicMenuImpl _$$PublicMenuImplFromJson(Map<String, dynamic> json) =>
    _$PublicMenuImpl(
      tenant: Tenant.fromJson(json['tenant'] as Map<String, dynamic>),
      branch: Branch.fromJson(json['branch'] as Map<String, dynamic>),
      qrCode: json['qr_code'] == null
          ? null
          : QrCode.fromJson(json['qr_code'] as Map<String, dynamic>),
      categories:
          (json['categories'] as List<dynamic>?)
              ?.map((e) => Category.fromJson(e as Map<String, dynamic>))
              .toList() ??
          const [],
      currency: json['currency'] as String? ?? 'USD',
      locale: json['locale'] as String? ?? 'en',
    );

Map<String, dynamic> _$$PublicMenuImplToJson(_$PublicMenuImpl instance) =>
    <String, dynamic>{
      'tenant': instance.tenant.toJson(),
      'branch': instance.branch.toJson(),
      'qr_code': instance.qrCode?.toJson(),
      'categories': instance.categories.map((e) => e.toJson()).toList(),
      'currency': instance.currency,
      'locale': instance.locale,
    };
