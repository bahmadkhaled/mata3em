// coverage:ignore-file
// GENERATED CODE - DO NOT MODIFY BY HAND
// ignore_for_file: type=lint
// ignore_for_file: unused_element, deprecated_member_use, deprecated_member_use_from_same_package, use_function_type_syntax_for_parameters, unnecessary_const, avoid_init_to_null, invalid_override_different_default_values_named, prefer_expression_function_bodies, annotate_overrides, invalid_annotation_target, unnecessary_question_mark

part of 'qr_code.dart';

// **************************************************************************
// FreezedGenerator
// **************************************************************************

T _$identity<T>(T value) => value;

final _privateConstructorUsedError = UnsupportedError(
  'It seems like you constructed your class using `MyClass._()`. This constructor is only meant to be used by freezed and you are not supposed to need it nor use it.\nPlease check the documentation here for more information: https://github.com/rrousselGit/freezed#adding-getters-and-methods-to-our-models',
);

QrCode _$QrCodeFromJson(Map<String, dynamic> json) {
  return _QrCode.fromJson(json);
}

/// @nodoc
mixin _$QrCode {
  int get id => throw _privateConstructorUsedError;
  String get label => throw _privateConstructorUsedError;
  String get menuUrl => throw _privateConstructorUsedError;
  String get token => throw _privateConstructorUsedError;
  int get scansCount => throw _privateConstructorUsedError;
  int? get branchId => throw _privateConstructorUsedError;

  /// Serializes this QrCode to a JSON map.
  Map<String, dynamic> toJson() => throw _privateConstructorUsedError;

  /// Create a copy of QrCode
  /// with the given fields replaced by the non-null parameter values.
  @JsonKey(includeFromJson: false, includeToJson: false)
  $QrCodeCopyWith<QrCode> get copyWith => throw _privateConstructorUsedError;
}

/// @nodoc
abstract class $QrCodeCopyWith<$Res> {
  factory $QrCodeCopyWith(QrCode value, $Res Function(QrCode) then) =
      _$QrCodeCopyWithImpl<$Res, QrCode>;
  @useResult
  $Res call({
    int id,
    String label,
    String menuUrl,
    String token,
    int scansCount,
    int? branchId,
  });
}

/// @nodoc
class _$QrCodeCopyWithImpl<$Res, $Val extends QrCode>
    implements $QrCodeCopyWith<$Res> {
  _$QrCodeCopyWithImpl(this._value, this._then);

  // ignore: unused_field
  final $Val _value;
  // ignore: unused_field
  final $Res Function($Val) _then;

  /// Create a copy of QrCode
  /// with the given fields replaced by the non-null parameter values.
  @pragma('vm:prefer-inline')
  @override
  $Res call({
    Object? id = null,
    Object? label = null,
    Object? menuUrl = null,
    Object? token = null,
    Object? scansCount = null,
    Object? branchId = freezed,
  }) {
    return _then(
      _value.copyWith(
            id: null == id
                ? _value.id
                : id // ignore: cast_nullable_to_non_nullable
                      as int,
            label: null == label
                ? _value.label
                : label // ignore: cast_nullable_to_non_nullable
                      as String,
            menuUrl: null == menuUrl
                ? _value.menuUrl
                : menuUrl // ignore: cast_nullable_to_non_nullable
                      as String,
            token: null == token
                ? _value.token
                : token // ignore: cast_nullable_to_non_nullable
                      as String,
            scansCount: null == scansCount
                ? _value.scansCount
                : scansCount // ignore: cast_nullable_to_non_nullable
                      as int,
            branchId: freezed == branchId
                ? _value.branchId
                : branchId // ignore: cast_nullable_to_non_nullable
                      as int?,
          )
          as $Val,
    );
  }
}

/// @nodoc
abstract class _$$QrCodeImplCopyWith<$Res> implements $QrCodeCopyWith<$Res> {
  factory _$$QrCodeImplCopyWith(
    _$QrCodeImpl value,
    $Res Function(_$QrCodeImpl) then,
  ) = __$$QrCodeImplCopyWithImpl<$Res>;
  @override
  @useResult
  $Res call({
    int id,
    String label,
    String menuUrl,
    String token,
    int scansCount,
    int? branchId,
  });
}

/// @nodoc
class __$$QrCodeImplCopyWithImpl<$Res>
    extends _$QrCodeCopyWithImpl<$Res, _$QrCodeImpl>
    implements _$$QrCodeImplCopyWith<$Res> {
  __$$QrCodeImplCopyWithImpl(
    _$QrCodeImpl _value,
    $Res Function(_$QrCodeImpl) _then,
  ) : super(_value, _then);

  /// Create a copy of QrCode
  /// with the given fields replaced by the non-null parameter values.
  @pragma('vm:prefer-inline')
  @override
  $Res call({
    Object? id = null,
    Object? label = null,
    Object? menuUrl = null,
    Object? token = null,
    Object? scansCount = null,
    Object? branchId = freezed,
  }) {
    return _then(
      _$QrCodeImpl(
        id: null == id
            ? _value.id
            : id // ignore: cast_nullable_to_non_nullable
                  as int,
        label: null == label
            ? _value.label
            : label // ignore: cast_nullable_to_non_nullable
                  as String,
        menuUrl: null == menuUrl
            ? _value.menuUrl
            : menuUrl // ignore: cast_nullable_to_non_nullable
                  as String,
        token: null == token
            ? _value.token
            : token // ignore: cast_nullable_to_non_nullable
                  as String,
        scansCount: null == scansCount
            ? _value.scansCount
            : scansCount // ignore: cast_nullable_to_non_nullable
                  as int,
        branchId: freezed == branchId
            ? _value.branchId
            : branchId // ignore: cast_nullable_to_non_nullable
                  as int?,
      ),
    );
  }
}

/// @nodoc
@JsonSerializable()
class _$QrCodeImpl implements _QrCode {
  const _$QrCodeImpl({
    required this.id,
    required this.label,
    required this.menuUrl,
    required this.token,
    this.scansCount = 0,
    this.branchId,
  });

  factory _$QrCodeImpl.fromJson(Map<String, dynamic> json) =>
      _$$QrCodeImplFromJson(json);

  @override
  final int id;
  @override
  final String label;
  @override
  final String menuUrl;
  @override
  final String token;
  @override
  @JsonKey()
  final int scansCount;
  @override
  final int? branchId;

  @override
  String toString() {
    return 'QrCode(id: $id, label: $label, menuUrl: $menuUrl, token: $token, scansCount: $scansCount, branchId: $branchId)';
  }

  @override
  bool operator ==(Object other) {
    return identical(this, other) ||
        (other.runtimeType == runtimeType &&
            other is _$QrCodeImpl &&
            (identical(other.id, id) || other.id == id) &&
            (identical(other.label, label) || other.label == label) &&
            (identical(other.menuUrl, menuUrl) || other.menuUrl == menuUrl) &&
            (identical(other.token, token) || other.token == token) &&
            (identical(other.scansCount, scansCount) ||
                other.scansCount == scansCount) &&
            (identical(other.branchId, branchId) ||
                other.branchId == branchId));
  }

  @JsonKey(includeFromJson: false, includeToJson: false)
  @override
  int get hashCode =>
      Object.hash(runtimeType, id, label, menuUrl, token, scansCount, branchId);

  /// Create a copy of QrCode
  /// with the given fields replaced by the non-null parameter values.
  @JsonKey(includeFromJson: false, includeToJson: false)
  @override
  @pragma('vm:prefer-inline')
  _$$QrCodeImplCopyWith<_$QrCodeImpl> get copyWith =>
      __$$QrCodeImplCopyWithImpl<_$QrCodeImpl>(this, _$identity);

  @override
  Map<String, dynamic> toJson() {
    return _$$QrCodeImplToJson(this);
  }
}

abstract class _QrCode implements QrCode {
  const factory _QrCode({
    required final int id,
    required final String label,
    required final String menuUrl,
    required final String token,
    final int scansCount,
    final int? branchId,
  }) = _$QrCodeImpl;

  factory _QrCode.fromJson(Map<String, dynamic> json) = _$QrCodeImpl.fromJson;

  @override
  int get id;
  @override
  String get label;
  @override
  String get menuUrl;
  @override
  String get token;
  @override
  int get scansCount;
  @override
  int? get branchId;

  /// Create a copy of QrCode
  /// with the given fields replaced by the non-null parameter values.
  @override
  @JsonKey(includeFromJson: false, includeToJson: false)
  _$$QrCodeImplCopyWith<_$QrCodeImpl> get copyWith =>
      throw _privateConstructorUsedError;
}
