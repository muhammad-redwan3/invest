<?php

namespace Database\Seeders;

use App\Models\IndustrialCity;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IndustrialCitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $industrialCities = [
            [
                'name' => 'المدينة الصناعية بحلب',
                'name_en' => 'Aleppo Industrial City',
                'code' => 'AIC-01',
                'region' => 'حلب',
                'address' => 'شيخ نجار الصناعية، حلب',
                'city' => 'حلب',
                'postal_code' => '16000',
                'coordinates_lat' => 36.2021,
                'coordinates_lng' => 37.1343,
                'total_area' => 4412000.00, // 4.4 مليون متر مربع
                'available_area' => 1500000.00,
                'occupied_area' => 2912000.00,
                'infrastructure_status' => 'partial',
                'establishment_date' => '2000-01-01',
                'contact_phone' => '+963214567890',
                'contact_email' => 'info@aic.gov.sy',
                'manager_name' => 'محمد أحمد السوري',
                'services_available' => [
                    'كهرباء',
                    'مياه',
                    'صرف صحي',
                    'اتصالات',
                    'غاز طبيعي',
                    'أمن وحراسة',
                    'إطفاء',
                    'طوارئ طبية'
                ],
                'industrial_sectors' => [
                    'صناعات نسيجية',
                    'صناعات غذائية',
                    'صناعات كيماوية',
                    'صناعات معدنية',
                    'صناعات دوائية'
                ],
                'facilities' => [
                    'مسجد',
                    'مطعم',
                    'مركز طبي',
                    'مكتب بريد',
                    'بنك',
                    'مغسلة سيارات'
                ],
                'is_active' => true,
                'description' => 'أكبر مدينة صناعية في سوريا، تضم أكثر من 1500 مصنع ومنشأة صناعية',
                'website' => 'https://aic.gov.sy'
            ],
            [
                'name' => 'المدينة الصناعية بدمشق',
                'name_en' => 'Damascus Industrial City',
                'code' => 'DIC-01',
                'region' => 'دمشق',
                'address' => 'عدرا الصناعية، ريف دمشق',
                'city' => 'دمشق',
                'postal_code' => '11000',
                'coordinates_lat' => 33.5138,
                'coordinates_lng' => 36.2765,
                'total_area' => 2500000.00,
                'available_area' => 800000.00,
                'occupied_area' => 1700000.00,
                'infrastructure_status' => 'complete',
                'establishment_date' => '1995-01-01',
                'contact_phone' => '+963113456789',
                'contact_email' => 'info@dic.gov.sy',
                'manager_name' => 'أحمد محمد الشامي',
                'services_available' => [
                    'كهرباء',
                    'مياه',
                    'صرف صحي',
                    'اتصالات',
                    'أمن وحراسة'
                ],
                'industrial_sectors' => [
                    'صناعات بلاستيكية',
                    'صناعات ورقية',
                    'صناعات خشبية',
                    'صناعات جلدية',
                    'صناعات إلكترونية'
                ],
                'facilities' => [
                    'مسجد',
                    'كافتيريا',
                    'عيادة'
                ],
                'is_active' => true,
                'description' => 'مدينة صناعية حديثة تخدم العاصمة دمشق والمناطق المحيطة',
                'website' => 'https://dic.gov.sy'
            ],
            [
                'name' => 'المدينة الصناعية بحمص',
                'name_en' => 'Homs Industrial City',
                'code' => 'HIC-01',
                'region' => 'حمص',
                'address' => 'حسياء الصناعية، حمص',
                'city' => 'حمص',
                'postal_code' => '21000',
                'coordinates_lat' => 34.7394,
                'coordinates_lng' => 36.7163,
                'total_area' => 1800000.00,
                'available_area' => 600000.00,
                'occupied_area' => 1200000.00,
                'infrastructure_status' => 'partial',
                'establishment_date' => '1998-01-01',
                'contact_phone' => '+963314567890',
                'contact_email' => 'info@hic.gov.sy',
                'manager_name' => 'خالد أحمد الحمصي',
                'services_available' => [
                    'كهرباء',
                    'مياه',
                    'صرف صحي',
                    'اتصالات',
                    'غاز طبيعي',
                    'أمن وحراسة'
                ],
                'industrial_sectors' => [
                    'صناعات كيماوية',
                    'صناعات بتروكيماوية',
                    'صناعات معدنية',
                    'صناعات الأسمنت',
                    'صناعات سيراميك'
                ],
                'facilities' => [
                    'مسجد',
                    'مستوصف طبي',
                    'مطعم',
                    'محطة وقود'
                ],
                'is_active' => true,
                'description' => 'مدينة صناعية متخصصة في الصناعات الكيماوية والثقيلة',
                'website' => 'https://hic.gov.sy'
            ],
            [
                'name' => 'المدينة الصناعية بطرطوس',
                'name_en' => 'Tartous Industrial City',
                'code' => 'TIC-01',
                'region' => 'طرطوس',
                'address' => 'الشيخ بدر الصناعية، طرطوس',
                'city' => 'طرطوس',
                'postal_code' => '18000',
                'coordinates_lat' => 34.8886,
                'coordinates_lng' => 35.8814,
                'total_area' => 1200000.00,
                'available_area' => 500000.00,
                'occupied_area' => 700000.00,
                'infrastructure_status' => 'under_development',
                'establishment_date' => '2005-01-01',
                'contact_phone' => '+963434567890',
                'contact_email' => 'info@tic.gov.sy',
                'manager_name' => 'عمر محمد الساحلي',
                'services_available' => [
                    'كهرباء',
                    'مياه',
                    'صرف صحي',
                    'اتصالات',
                    'أمن وحراسة',
                    'ميناء تجاري'
                ],
                'industrial_sectors' => [
                    'صناعات غذائية',
                    'صناعات بحرية',
                    'صناعات نسيجية',
                    'تعليب وتجميد الأسماك',
                    'صناعات خشبية'
                ],
                'facilities' => [
                    'مسجد',
                    'عيادة طبية',
                    'مطعم',
                    'محطة وقود'
                ],
                'is_active' => true,
                'description' => 'مدينة صناعية ساحلية متخصصة في الصناعات البحرية والغذائية',
                'website' => 'https://tic.gov.sy'
            ],
            [
                'name' => 'المدينة الصناعية باللاذقية',
                'name_en' => 'Latakia Industrial City',
                'code' => 'LIC-01',
                'region' => 'اللاذقية',
                'address' => 'قسطل معاف الصناعية، اللاذقية',
                'city' => 'اللاذقية',
                'postal_code' => '14000',
                'coordinates_lat' => 35.5138,
                'coordinates_lng' => 35.7814,
                'total_area' => 900000.00,
                'available_area' => 350000.00,
                'occupied_area' => 550000.00,
                'infrastructure_status' => 'complete',
                'establishment_date' => '2003-01-01',
                'contact_phone' => '+963414567890',
                'contact_email' => 'info@lic.gov.sy',
                'manager_name' => 'سمير أحمد الساحلي',
                'services_available' => [
                    'كهرباء',
                    'مياه',
                    'صرف صحي',
                    'اتصالات',
                    'أمن وحراسة',
                    'ميناء تجاري'
                ],
                'industrial_sectors' => [
                    'صناعات غذائية',
                    'صناعات تبغ',
                    'صناعات نسيجية',
                    'تعليب وتجميد الأسماك',
                    'صناعات بحرية'
                ],
                'facilities' => [
                    'مسجد',
                    'عيادة طبية',
                    'مطعم',
                    'محطة وقود'
                ],
                'is_active' => true,
                'description' => 'مدينة صناعية ساحلية تخدم المنطقة الساحلية السورية',
                'website' => 'https://lic.gov.sy'
            ]
        ];

        foreach ($industrialCities as $city) {
            IndustrialCity::create($city);
        }
    }
}
