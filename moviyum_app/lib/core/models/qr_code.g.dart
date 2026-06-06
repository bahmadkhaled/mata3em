// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'qr_code.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

_$QrCodeImpl _$$QrCodeImplFromJson(Map<String, dynamic> json) => _$QrCodeImpl(
  id: (json['id'] as num).toInt(),
  label: json['label'] as String,
  menuUrl: json['menu_url'] as String,
  token: json['token'] as String,
  scansCount: (json['scans_count'] as num?)?.toInt() ?? 0,
  branchId: (json['branch_id'] as num?)?.toInt(),
);

Map<String, dynamic> _$$QrCodeImplToJson(_$QrCodeImpl instance) =>
    <String, dynamic>{
      'id': instance.id,
      'label': instance.label,
      'menu_url': instance.menuUrl,
      'token': instance.token,
      'scans_count': instance.scansCount,
      'branch_id': instance.branchId,
    };
