// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'menu_item.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

_$MenuItemImpl _$$MenuItemImplFromJson(Map<String, dynamic> json) =>
    _$MenuItemImpl(
      id: (json['id'] as num).toInt(),
      name: json['name'] as String,
      description: json['description'] as String?,
      price: (json['price'] as num).toDouble(),
      comparePrice: (json['compare_price'] as num?)?.toDouble(),
      isAvailable: json['is_available'] as bool,
      isFeatured: json['is_featured'] as bool,
      allergens: (json['allergens'] as List<dynamic>?)
          ?.map((e) => e as String)
          .toList(),
      calories: (json['calories'] as num?)?.toInt(),
      sortOrder: (json['sort_order'] as num).toInt(),
      images: (json['images'] as List<dynamic>?)
          ?.map((e) => e as String)
          .toList(),
      thumbUrl: json['thumb_url'] as String?,
    );

Map<String, dynamic> _$$MenuItemImplToJson(_$MenuItemImpl instance) =>
    <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
      'description': instance.description,
      'price': instance.price,
      'compare_price': instance.comparePrice,
      'is_available': instance.isAvailable,
      'is_featured': instance.isFeatured,
      'allergens': instance.allergens,
      'calories': instance.calories,
      'sort_order': instance.sortOrder,
      'images': instance.images,
      'thumb_url': instance.thumbUrl,
    };
