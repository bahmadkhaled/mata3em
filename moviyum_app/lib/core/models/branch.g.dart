// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'branch.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

_$BranchImpl _$$BranchImplFromJson(Map<String, dynamic> json) => _$BranchImpl(
  id: (json['id'] as num).toInt(),
  name: json['name'] as String,
  phone: json['phone'] as String?,
  whatsapp: json['whatsapp'] as String?,
  address: json['address'] as String?,
  mapsUrl: json['maps_url'] as String?,
  isActive: json['is_active'] as bool? ?? true,
  isOpenNow: json['is_open_now'] as bool? ?? false,
  openingHours: json['opening_hours'] as Map<String, dynamic>?,
);

Map<String, dynamic> _$$BranchImplToJson(_$BranchImpl instance) =>
    <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
      'phone': instance.phone,
      'whatsapp': instance.whatsapp,
      'address': instance.address,
      'maps_url': instance.mapsUrl,
      'is_active': instance.isActive,
      'is_open_now': instance.isOpenNow,
      'opening_hours': instance.openingHours,
    };
