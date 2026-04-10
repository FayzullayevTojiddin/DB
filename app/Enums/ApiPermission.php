<?php

namespace App\Enums;

enum ApiPermission: string
{
    case FakultetsView = 'fakultets.view';
    case FakultetsManage = 'fakultets.manage';
    case KafedrasView = 'kafedras.view';
    case KafedrasManage = 'kafedras.manage';
    case DirectionsView = 'directions.view';
    case DirectionsManage = 'directions.manage';
    case GroupsView = 'groups.view';
    case GroupsManage = 'groups.manage';
    case StudentsView = 'students.view';
    case StudentsManage = 'students.manage';
    case TeachersView = 'teachers.view';
    case TeachersManage = 'teachers.manage';
    case DekansView = 'dekans.view';
    case DekansManage = 'dekans.manage';
    case KuratorsView = 'kurators.view';
    case KuratorsManage = 'kurators.manage';
    case EducationLevelsView = 'education_levels.view';
    case EducationLevelsManage = 'education_levels.manage';
    case EducationFormsView = 'education_forms.view';
    case EducationFormsManage = 'education_forms.manage';
    case PositionsView = 'positions.view';
    case PositionsManage = 'positions.manage';
    case All = '*';

    public function label(): string
    {
        return match ($this) {
            self::FakultetsView => 'Fakultetlarni ko\'rish',
            self::FakultetsManage => 'Fakultetlarni boshqarish',
            self::KafedrasView => 'Kafedralarni ko\'rish',
            self::KafedrasManage => 'Kafedralarni boshqarish',
            self::DirectionsView => 'Yo\'nalishlarni ko\'rish',
            self::DirectionsManage => 'Yo\'nalishlarni boshqarish',
            self::GroupsView => 'Guruhlarni ko\'rish',
            self::GroupsManage => 'Guruhlarni boshqarish',
            self::StudentsView => 'Talabalarni ko\'rish',
            self::StudentsManage => 'Talabalarni boshqarish',
            self::TeachersView => 'O\'qituvchilarni ko\'rish',
            self::TeachersManage => 'O\'qituvchilarni boshqarish',
            self::DekansView => 'Dekanlarni ko\'rish',
            self::DekansManage => 'Dekanlarni boshqarish',
            self::KuratorsView => 'Kuratorlarni ko\'rish',
            self::KuratorsManage => 'Kuratorlarni boshqarish',
            self::EducationLevelsView => 'Ta\'lim darajalarini ko\'rish',
            self::EducationLevelsManage => 'Ta\'lim darajalarini boshqarish',
            self::EducationFormsView => 'Ta\'lim shakllarini ko\'rish',
            self::EducationFormsManage => 'Ta\'lim shakllarini boshqarish',
            self::PositionsView => 'Lavozimlarni ko\'rish',
            self::PositionsManage => 'Lavozimlarni boshqarish',
            self::All => 'Barcha ruxsatlar',
        };
    }
}
