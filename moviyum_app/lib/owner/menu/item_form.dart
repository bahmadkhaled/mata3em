import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import '../../core/models/menu_item.dart';
import '../../core/theme/app_theme.dart';

class ItemFormSheet extends StatefulWidget {
  const ItemFormSheet({
    super.key,
    this.item,
    this.onSave,
  });

  final MenuItem? item;
  final Future<void> Function(Map<String, dynamic> data)? onSave;

  @override
  State<ItemFormSheet> createState() => _ItemFormSheetState();
}

class _ItemFormSheetState extends State<ItemFormSheet> {
  final _nameEn = TextEditingController();
  final _descEn = TextEditingController();
  final _price = TextEditingController();
  final _comparePrice = TextEditingController();
  final _calories = TextEditingController();
  bool _available = true;
  bool _featured = false;
  final Set<String> _allergens = {};
  bool _saving = false;

  static const _allergenOptions = [
    'gluten',
    'dairy',
    'nuts',
    'eggs',
    'soy',
    'halal',
    'vegan',
  ];

  @override
  void initState() {
    super.initState();
    final item = widget.item;
    if (item != null) {
      _nameEn.text = item.name;
      _descEn.text = item.description ?? '';
      _price.text = item.price.toString();
      _comparePrice.text = item.comparePrice?.toString() ?? '';
      _calories.text = item.calories?.toString() ?? '';
      _available = item.isAvailable;
      _featured = item.isFeatured;
      _allergens.addAll(item.allergens ?? []);
    }
  }

  @override
  void dispose() {
    _nameEn.dispose();
    _descEn.dispose();
    _price.dispose();
    _comparePrice.dispose();
    _calories.dispose();
    super.dispose();
  }

  Future<void> _save() async {
    if (widget.onSave == null) return;
    setState(() => _saving = true);
    await widget.onSave!({
      'name': {'en': _nameEn.text.trim()},
      'description': {'en': _descEn.text.trim()},
      'price': double.tryParse(_price.text) ?? 0,
      if (_comparePrice.text.isNotEmpty)
        'compare_price': double.tryParse(_comparePrice.text),
      'is_available': _available,
      'is_featured': _featured,
      'allergens': _allergens.toList(),
      if (_calories.text.isNotEmpty) 'calories': int.tryParse(_calories.text),
    });
    if (mounted) Navigator.pop(context);
  }

  @override
  Widget build(BuildContext context) {
    return DraggableScrollableSheet(
      initialChildSize: 0.85,
      minChildSize: 0.5,
      maxChildSize: 0.95,
      expand: false,
      builder: (context, scrollController) => Padding(
        padding: const EdgeInsets.all(16),
        child: ListView(
          controller: scrollController,
          children: [
            Text(
              widget.item == null ? 'Add item' : 'Edit item',
              style: Theme.of(context).textTheme.titleLarge,
            ),
            const SizedBox(height: 16),
            TextField(
              controller: _nameEn,
              decoration: const InputDecoration(labelText: 'Name'),
            ),
            const SizedBox(height: 12),
            TextField(
              controller: _descEn,
              decoration: const InputDecoration(labelText: 'Description'),
              maxLines: 3,
            ),
            const SizedBox(height: 12),
            Row(
              children: [
                Expanded(
                  child: TextField(
                    controller: _price,
                    decoration: const InputDecoration(labelText: 'Price'),
                    keyboardType:
                        const TextInputType.numberWithOptions(decimal: true),
                    inputFormatters: [
                      FilteringTextInputFormatter.allow(RegExp(r'[\d.]')),
                    ],
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: TextField(
                    controller: _comparePrice,
                    decoration:
                        const InputDecoration(labelText: 'Compare price'),
                    keyboardType:
                        const TextInputType.numberWithOptions(decimal: true),
                  ),
                ),
              ],
            ),
            SwitchListTile(
              title: const Text('Available'),
              value: _available,
              activeThumbColor: AppColors.primary,
              onChanged: (v) => setState(() => _available = v),
            ),
            SwitchListTile(
              title: const Text('Featured'),
              value: _featured,
              activeThumbColor: AppColors.primary,
              onChanged: (v) => setState(() => _featured = v),
            ),
            const Text('Allergens'),
            Wrap(
              spacing: 8,
              children: _allergenOptions.map((a) {
                final selected = _allergens.contains(a);
                return FilterChip(
                  label: Text(a),
                  selected: selected,
                  onSelected: (v) {
                    setState(() {
                      if (v) {
                        _allergens.add(a);
                      } else {
                        _allergens.remove(a);
                      }
                    });
                  },
                );
              }).toList(),
            ),
            TextField(
              controller: _calories,
              decoration: const InputDecoration(labelText: 'Calories (optional)'),
              keyboardType: TextInputType.number,
            ),
            const SizedBox(height: 24),
            ElevatedButton(
              onPressed: _saving ? null : _save,
              child: _saving
                  ? const SizedBox(
                      height: 22,
                      width: 22,
                      child: CircularProgressIndicator(strokeWidth: 2),
                    )
                  : const Text('Save'),
            ),
          ],
        ),
      ),
    );
  }
}
