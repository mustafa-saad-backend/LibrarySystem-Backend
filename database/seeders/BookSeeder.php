<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;

use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
     $books = [
    [
        'title' => 'الأيام',
        'author' => 'طه حسين',
        'category' => 'أدبي',
        'description' => 'سيرة ذاتية خالدة يروي فيها عميد الأدب العربي طه حسين رحلته من ظلام القرية إلى نور المعرفة. حكاية إنسانية مؤثرة تجعلك تعيش كل لحظة ألماً وأملاً، وتكتشف كيف يمكن للإنسان أن يتحدى إعاقته ليصبح منارة للعلم.',
        'image' => 'https://raw.githubusercontent.com/saleemghadeer6-sud/athar-images/main/1.jpg',
        'quantity' => 5,
        'price' => 45000,
        'rating' => 4.8,
    ],
    [
        'title' => 'موسم الهجرة إلى الشمال',
        'author' => 'الطيب صالح',
        'category' => 'أدبي',
        'description' => 'رواية أيقونية تحكي عن الصراع بين الشرق والغرب من خلال شخصية مصطفى سعيد. عمل يغوص في أعماق الهوية والاستعمار، ويتناول قضايا الاغتراب والانتماء بأسلوب سردي فريد يخطف الأنفاس.',
        'image' => 'https://raw.githubusercontent.com/saleemghadeer6-sud/athar-images/main/2.jpg',
        'quantity' => 4,
        'price' => 42000,
        'rating' => 4.7,
    ],
    [
        'title' => 'الأجنحة المتكسرة',
        'author' => 'جبران خليل جبران',
        'category' => 'أدبي',
        'description' => 'رواية شعرية فلسفية تتحدث عن الحب والحرية والقدر، بأسلوب جبران الساحر الذي يلامس الروح. حكاية عن الحب المستحيل الذي يعيش في الذاكرة للأبد، وعن القيود الاجتماعية التي تكسر أجنحة العاشقين.',
        'image' => 'https://raw.githubusercontent.com/saleemghadeer6-sud/athar-images/main/3.jpg',
        'quantity' => 4,
        'price' => 35000,
        'rating' => 4.6,
    ],
    [
        'title' => 'مقدمة ابن خلدون',
        'author' => 'عبد الرحمن بن خلدون',
        'category' => 'تاريخي',
        'description' => 'أعظم كتاب في علم الاجتماع والتاريخ. وضع فيه ابن خلدون أسس فهم قيام وسقوط الحضارات، ولا يزال مرجعاً عالمياً حتى يومنا هذا. كتاب سيغير نظرتك للتاريخ وكيف تتشكل الأمم وتنهار.',
        'image' => 'https://raw.githubusercontent.com/saleemghadeer6-sud/athar-images/main/4.jpg',
        'quantity' => 2,
        'price' => 95000,
        'rating' => 4.9,
    ],
    [
        'title' => 'صلاح الدين الأيوبي',
        'author' => 'علي الصلابي',
        'category' => 'تاريخي',
        'description' => 'سيرة مفصلة لقائد معركة حطين ومحرر القدس، تستعرض حياته وفتوحاته وأخلاقه كقائد إسلامي فذ غير مجرى التاريخ. حكاية عن القيادة والإيمان والتضحية في سبيل المبدأ.',
        'image' => 'https://raw.githubusercontent.com/saleemghadeer6-sud/athar-images/main/5.jpg',
        'quantity' => 6,
        'price' => 55000,
        'rating' => 4.7,
    ],
    [
        'title' => 'تاريخ بغداد',
        'author' => 'الخطيب البغدادي',
        'category' => 'تاريخي',
        'description' => 'موسوعة تاريخية عظيمة توثق تاريخ مدينة بغداد منذ تأسيسها، وتعد من أهم المراجع في التاريخ الإسلامي والحضارة العربية. كتاب يغوص في تفاصيل مدينة السلام وعلمائها وأحيائها.',
        'image' => 'https://raw.githubusercontent.com/saleemghadeer6-sud/athar-images/main/6.jpg',
        'quantity' => 2,
        'price' => 100000,
        'rating' => 4.8,
    ],
    [
        'title' => 'الكون',
        'author' => 'كارل ساغان',
        'category' => 'علمي',
        'description' => 'كتاب مذهل يأخذك في رحلة عبر الفضاء والزمن، يشرح أسرار الكون بلغة أدبية ساحرة. سيعيد إليك شغف الاكتشاف ويجعلك تنظر للسماء بشكل مختلف، ويجعلك تدرك كم نحن صغار في هذا الكون الواسع.',
        'image' => 'https://raw.githubusercontent.com/saleemghadeer6-sud/athar-images/main/7.jpg',
        'quantity' => 5,
        'price' => 72000,
        'rating' => 4.9,
    ],
    [
        'title' => 'تاريخ موجز للزمن',
        'author' => 'ستيفن هوكينج',
        'category' => 'علمي',
        'description' => 'رحلة شيقة في الفيزياء الحديثة والثقوب السوداء ونظرية الانفجار العظيم. هوكينج يبسط أعقد النظريات بأسلوب يجعل العلم متعة للجميع، ويجيب على أسئلة الوجود الكبرى.',
        'image' => 'https://raw.githubusercontent.com/saleemghadeer6-sud/athar-images/main/8.jpg',
        'quantity' => 4,
        'price' => 65000,
        'rating' => 4.8,
    ],
    [
        'title' => 'أصل الأنواع',
        'author' => 'تشارلز داروين',
        'category' => 'علمي',
        'description' => 'الكتاب الذي غير فهمنا للحياة على الأرض. يقدم داروين نظرية التطور بأسلوب علمي دقيق، ويشرح كيف تنوعت الكائنات الحية عبر ملايين السنين. كتاب سيغير نظرتك للحياة.',
        'image' => 'https://raw.githubusercontent.com/saleemghadeer6-sud/athar-images/main/9.jpg',
        'quantity' => 2,
        'price' => 85000,
        'rating' => 4.7,
    ],
    [
        'title' => 'العادات الذرية',
        'author' => 'جيمس كلير',
        'category' => 'تطوير الذات',
        'description' => 'دليل عملي لبناء عادات صغيرة تحقق نتائج كبيرة. كتاب غيّر حياة الملايين حول العالم، ويعلمك كيف تشكل نظاماً يومياً يقودك للنجاح، وكيف تتخلص من العادات السيئة خطوة بخطوة.',
        'image' => 'https://raw.githubusercontent.com/saleemghadeer6-sud/athar-images/main/10.jpg',
        'quantity' => 8,
        'price' => 58000,
        'rating' => 4.8,
    ],
    [
        'title' => 'فن اللامبالاة',
        'author' => 'مارك مانسون',
        'category' => 'تطوير الذات',
        'description' => 'كتاب يغير منظورك للحياة، يعلمك كيف تركز على ما يهم حقاً وتتخلى عن الضغوط غير المجدية. أسلوب صادق وجريء بعيد عن الكليشيهات، ويعطيك مفاتيح السعادة الحقيقية.',
        'image' => 'https://raw.githubusercontent.com/saleemghadeer6-sud/athar-images/main/11.jpg',
        'quantity' => 6,
        'price' => 52000,
        'rating' => 4.5,
    ],
    [
        'title' => 'كيف تكسب الأصدقاء وتؤثر في الناس',
        'author' => 'ديل كارنيجي',
        'category' => 'تطوير الذات',
        'description' => 'الكتاب الكلاسيكي الذي غير حياة الملايين. يقدم قواعد ذهبية للتعامل مع الناس وبناء علاقات ناجحة، بأسلوب عملي وقصص واقعية مؤثرة. كتاب سيغير طريقة تواصلك مع الآخرين.',
        'image' => 'https://raw.githubusercontent.com/saleemghadeer6-sud/athar-images/main/12.jpg',
        'quantity' => 7,
        'price' => 45000,
        'rating' => 4.7,
    ],
    [
        'title' => 'مئة عام من العزلة',
        'author' => 'غابرييل غارسيا ماركيز',
        'category' => 'روايات',
        'description' => 'تحفة الأدب اللاتيني التي تحكي قصة عائلة بوينديا عبر أجيال. رواية ساحرة تمزج الواقع بالخيال، وتأخذك إلى عالم ماكوندو السحري. عمل خالد سيبقى في ذاكرتك للأبد.',
        'image' => 'https://raw.githubusercontent.com/saleemghadeer6-sud/athar-images/main/13.jpg',
        'quantity' => 5,
        'price' => 65000,
        'rating' => 4.9,
    ],
    [
        'title' => 'الجريمة والعقاب',
        'author' => 'فيودور دوستويفسكي',
        'category' => 'روايات',
        'description' => 'رواية نفسية عميقة تحلل صراع الإنسان مع ذاته وذنوبه. دوستويفسكي يغوص في أعماق النفس البشرية في واحدة من أعظم روايات الأدب العالمي. حكاية عن الذنب والفداء والخلاص.',
        'image' => 'https://raw.githubusercontent.com/saleemghadeer6-sud/athar-images/main/14.jpg',
        'quantity' => 4,
        'price' => 68000,
        'rating' => 4.9,
    ],
    [
        'title' => 'شيفرة دا فينشي',
        'author' => 'دان براون',
        'category' => 'روايات',
        'description' => 'رواية إثارة وغموض تأخذك في رحلة للبحث عن سر دفن في أعمال ليوناردو دا فينشي. تمزج بين التاريخ والفن والخيال بأسلوب يخطف الأنفاس، وتجعلك غير قادر على تركها.',
        'image' => 'https://raw.githubusercontent.com/saleemghadeer6-sud/athar-images/main/15.jpg',
        'quantity' => 6,
        'price' => 55000,
        'rating' => 4.8,
    ],
    [
        'title' => 'ديوان المتنبي',
        'author' => 'أبو الطيب المتنبي',
        'category' => 'شعر',
        'description' => 'ديوان شاعر العربية الأكبر، يحتوي على قصائد خالدة في الحكمة والفخر والرثاء. كلماته لا تزال تردد حتى اليوم، وتلهم الأجيال. كتاب يجمع أعظم ما قالته العربية.',
        'image' => 'https://raw.githubusercontent.com/saleemghadeer6-sud/athar-images/main/16.jpg',
        'quantity' => 3,
        'price' => 75000,
        'rating' => 4.9,
    ],
    [
        'title' => 'ديوان أحمد شوقي',
        'author' => 'أحمد شوقي',
        'category' => 'شعر',
        'description' => 'ديوان أمير الشعراء، يحتوي على قصائد في الحب والوطن والفلسفة، بأسلوب شعري رفيع. كلماته تجمع بين الفخامة والعذوبة، وتلامس القلب والعقل.',
        'image' => 'https://raw.githubusercontent.com/saleemghadeer6-sud/athar-images/main/17.jpg',
        'quantity' => 4,
        'price' => 45000,
        'rating' => 4.7,
    ],
    [
        'title' => 'ديوان أبو القاسم الشابي',
        'author' => 'أبو القاسم الشابي',
        'category' => 'شعر',
        'description' => 'ديوان شاعر تونس الخالد، يحتوي على أجمل قصائد الثورة والحب والأمل. كلماته تهز القلوب وتوقظ الأرواح، وتجعلك تؤمن أن الحياة تستحق أن تعاش.',
        'image' => 'https://raw.githubusercontent.com/saleemghadeer6-sud/athar-images/main/18.jpg',
        'quantity' => 5,
        'price' => 40000,
        'rating' => 4.8,
    ],
];

        foreach ($books as $data) {
            $category = Category::firstOrCreate(
                ['name_en' => $data['category']],
                [
                    'name_en' => $data['category'],
                    'name_ar' => $data['category'],
                ]
            );

            Book::updateOrCreate(
                ['title' => $data['title']],
                [
                    'category_id' => $category->id,
                    'title'       => $data['title'],
                    'author'      => $data['author'],
                    'description' => $data['description'],
                    'price'       => $data['price'],
                    'quantity'    => $data['quantity'],
                    'image'       => $data['image'],
                    'rating'      => $data['rating'],
                ]
            );
        }
    }
}
