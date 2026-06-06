import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';

class CategoryFormSheet extends StatefulWidget {
  const CategoryFormSheet({
    super.key,
    this.initialName,
    this.onSave,
  });

  final String? initialName;
  final Future<void> Function(Map<String, dynamic> data, XFile? image)?
      onSave;

  @override
  State<CategoryFormSheet> createState() => _CategoryFormSheetState();
}

class _CategoryFormSheetState extends State<CategoryFormSheet>
    with SingleTickerProviderStateMixin {
  late final TabController _tabs;
  final _nameEn = TextEditingController();
  final _nameAr = TextEditingController();
  final _nameFr = TextEditingController();
  XFile? _image;
  bool _saving = false;

  @override
  void initState() {
    super.initState();
    _tabs = TabController(length: 3, vsync: this);
    if (widget.initialName != null) _nameEn.text = widget.initialName!;
  }

  @override
  void dispose() {
    _tabs.dispose();
    _nameEn.dispose();
    _nameAr.dispose();
    _nameFr.dispose();
    super.dispose();
  }

  Future<void> _pickImage() async {
    final picker = ImagePicker();
    final file = await picker.pickImage(source: ImageSource.gallery);
    if (file != null) setState(() => _image = file);
  }

  Future<void> _save() async {
    if (widget.onSave == null) return;
    setState(() => _saving = true);
    final data = {
      'name': {
        'en': _nameEn.text.trim(),
        if (_nameAr.text.isNotEmpty) 'ar': _nameAr.text.trim(),
        if (_nameFr.text.isNotEmpty) 'fr': _nameFr.text.trim(),
      },
    };
    await widget.onSave!(data, _image);
    if (mounted) Navigator.pop(context);
  }

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: EdgeInsets.only(
        bottom: MediaQuery.viewInsetsOf(context).bottom,
        left: 16,
        right: 16,
        top: 16,
      ),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          TabBar(
            controller: _tabs,
            tabs: const [Tab(text: 'EN'), Tab(text: 'AR'), Tab(text: 'FR')],
          ),
          SizedBox(
            height: 120,
            child: TabBarView(
              controller: _tabs,
              children: [
                TextField(
                  controller: _nameEn,
                  decoration: const InputDecoration(labelText: 'Name (EN)'),
                ),
                TextField(
                  controller: _nameAr,
                  decoration: const InputDecoration(labelText: 'Name (AR)'),
                ),
                TextField(
                  controller: _nameFr,
                  decoration: const InputDecoration(labelText: 'Name (FR)'),
                ),
              ],
            ),
          ),
          ListTile(
            leading: const Icon(Icons.image),
            title: Text(_image == null ? 'Pick image' : _image!.name),
            onTap: _pickImage,
          ),
          Row(
            children: [
              Expanded(
                child: OutlinedButton(
                  onPressed: () => Navigator.pop(context),
                  child: const Text('Cancel'),
                ),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: ElevatedButton(
                  onPressed: _saving ? null : _save,
                  child: _saving
                      ? const SizedBox(
                          height: 20,
                          width: 20,
                          child: CircularProgressIndicator(strokeWidth: 2),
                        )
                      : const Text('Save'),
                ),
              ),
            ],
          ),
          const SizedBox(height: 16),
        ],
      ),
    );
  }
}
