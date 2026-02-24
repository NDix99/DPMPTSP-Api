# Database Seeders - Migration Guide

## Overview
Seeders ini adalah hasil migrasi dari `dpmptsp-referensi` (Next.js + Prisma) ke `dpmptsp-api` (Laravel).

## Quick Start

```bash
# Run all seeders at once
php artisan db:seed --class=CompletePermitSeeder

# Or run individually
php artisan db:seed --class=DinasSeeder
php artisan db:seed --class=PKKPRBerusahaSeeder
php artisan db:seed --class=PermitSubmissionSeeder
```

## Seeder Status

### ✅ Completed
- [x] `DinasSeeder.php` - Dinas/Instansi data
- [x] `PKKPRBerusahaSeeder.php` - PKKPR Berusaha template
- [x] `PermitSubmissionSeeder.php` - Dummy submissions for testing
- [x] `CompletePermitSeeder.php` - Master seeder

### ⏳ TODO - High Priority
- [ ] `PKKPRNonBerusahaSeeder.php` - PKKPR Non-Berusaha template
- [ ] PDF Templates for PKKPR (Blade views)

### ⏳ TODO - Medium Priority  
- [ ] `SIUPSeeder.php` - SIUP template
- [ ] `TDPSeeder.php` - TDP template
- [ ] `IMBSeeder.php` - IMB template
- [ ] `HOSeeder.php` - HO template
- [ ] `SITUSeeder.php` - SITU template
- [ ] `SIUJKSeeder.php` - SIUJK template

### ⏳ TODO - Low Priority
- [ ] PDF Templates for all permit types
- [ ] Email templates
- [ ] System settings

## Reference Files

All seeder data is based on files in `dpmptsp-referensi/prisma/seeds/`:

| Referensi File | Laravel Seeder | Status |
|----------------|----------------|--------|
| `pkkpr-berusaha-form.ts` | `PKKPRBerusahaSeeder.php` | ✅ Done |
| `pkkpr-non-berusaha-form.ts` | `PKKPRNonBerusahaSeeder.php` | ⏳ TODO |
| `pkkpr-templates.ts` | PDF Blade templates | ⏳ TODO |
| `seed-dynamic-forms.ts` | Multiple seeders | ⏳ TODO |
| `permit-types.ts` | Included in DinasSeeder | ✅ Done |

## Form Schema Structure

### Referensi (Prisma)
```typescript
{
  formSchema: {
    title: string,
    sections: [{
      id: string,
      title: string,
      fields: [...]
    }]
  }
}
```

### Laravel
```php
[
  'form_fields' => json_encode([
    'title' => string,
    'sections' => [[
      'id' => string,
      'title' => string,
      'fields' => [...]
    ]]
  ])
]
```

## Creating New Seeder

### Step 1: Create Seeder File
```bash
php artisan make:seeder YourPermitSeeder
```

### Step 2: Implement Seeder
```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PermitTemplate;
use App\Models\Dinas;

class YourPermitSeeder extends Seeder
{
    public function run(): void
    {
        $dinas = Dinas::where('code', 'YOUR_CODE')->first();
        
        PermitTemplate::updateOrCreate(
            ['id' => YOUR_ID],
            [
                'name' => 'Your Permit Name',
                'dinas_id' => $dinas->id,
                'description' => 'Description',
                'required_documents' => json_encode([...]),
                'form_fields' => json_encode($this->getFormSchema()),
            ]
        );
    }

    private function getFormSchema(): array
    {
        return [
            'title' => 'Form Title',
            'sections' => [...]
        ];
    }
}
```

### Step 3: Add to CompletePermitSeeder
```php
$this->call(YourPermitSeeder::class);
```

## Important Notes

1. **ID Management**: Use specific IDs for templates to maintain consistency
   - PKKPR Berusaha: ID 1
   - PKKPR Non-Berusaha: ID 2
   - SIUP: ID 3
   - TDP: ID 4
   - etc.

2. **Dinas Codes**: Must match between seeders
   - DPMPTSP: General permits
   - PUPR: Construction/spatial planning
   - KESEHATAN: Health-related permits

3. **Form Fields**: Must match PDF template variables exactly

4. **Testing**: Always create dummy submissions after seeding templates

## PDF Template Creation

PDF templates should be created in `resources/views/pdf/`:

```
resources/views/pdf/
├── pkkpr-berusaha.blade.php
├── pkkpr-nonberusaha.blade.php
├── siup.blade.php
├── tdp.blade.php
└── ...
```

Variables in Blade templates must match `form_fields` schema.

## Troubleshooting

### Issue: Foreign key constraint fails
**Solution**: Run DinasSeeder first before other seeders

### Issue: Duplicate entry
**Solution**: Use `updateOrCreate` instead of `create`

### Issue: JSON encoding error
**Solution**: Ensure all arrays are properly structured before json_encode

## Next Steps

1. Complete all TODO seeders
2. Create PDF Blade templates
3. Test each permit type end-to-end
4. Verify all variables match between form and PDF
5. Create comprehensive test submissions

## Contact

For questions about migration, refer to:
- `.kiro/steering/migrasi-dpmptsp-referensi-ke-api.md`
- Original files in `dpmptsp-referensi/prisma/seeds/`
