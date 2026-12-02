<?php
// Single source of truth for all posts. Add new posts here.
// 'listed' => true  : shown as a card on blogs.php
// 'teaser'          : short text used in the sidebar "Latest Posts"
$posts = [
    'sacred-sounds' => [
        'title'   => 'Sacred Sounds',
        'listed'  => true,
        'excerpt' => 'Experience the transformative power of sacred chanting as we gather in unity to create harmony.',
        'teaser'  => 'Experience the power of sacred chanting.',
        'image'   => 'static/1.jpg',
        'alt'     => 'Buddhist worshippers praying inside a temple',
        'heading' => 'Spiritual Awakening',
        'intro'   => 'In the heart of our bustling city lies a tranquil oasis, a sanctuary where the cacophony of everyday life fades into the background, and the gentle rhythm of mindfulness takes center stage. Welcome to our Buddhist center, a haven for seekers of inner peace, wisdom, and spiritual growth. Step through our doors and leave the stresses of the outside world behind. Here, amidst the calming ambiance of our sacred space, you\'ll find respite from the noise and chaos of modern life.',
        'body'    => 'One of the greatest treasures of our center is the vibrant community of seekers who gather here, bound together by a shared commitment to growth, compassion, and awakening. In our gatherings, workshops, and events, you\'ll find kindred spirits, fellow travelers on the path, and lifelong friends. Together, we support one another, inspire one another, and celebrate the beauty of the human spirit as we navigate the joys and challenges of life. Whether you\'re seeking solace in times of turmoil or wisdom in moments of uncertainty, you are welcome here.',
    ],
    'inner-reflection' => [
        'title'   => 'Inner Reflection',
        'listed'  => true,
        'excerpt' => 'Delve into the meditative practice of calligraphy, as each brushstroke becomes a reflection of your inner self.',
        'teaser'  => 'Discover calligraphy as a meditative practice.',
        'image'   => 'static/1.jpg',
        'alt'     => 'Traditional Buddhist temple surrounded by autumn leaves',
        'heading' => 'The Art of Mindful Calligraphy',
        'intro'   => 'Calligraphy is more than beautiful writing; it is a practice of presence. With ink, brush, and a quiet mind, every stroke asks you to slow down and breathe. There is no rushing and no undoing, only the honest meeting of hand, breath, and attention. In our weekly sessions, you will learn to let each line flow from stillness, and discover how the page becomes a gentle mirror of your inner self.',
        'body'    => 'Our calligraphy circle meets every week in the quiet hall of the temple. Beginners are always welcome, and no experience is needed, only patience and an open heart. We begin each session with a few minutes of silent breathing, then prepare the ink together and practice simple characters such as peace, compassion, and mindfulness. Many participants find that the steady rhythm of the brush calms the mind, and that the finished pages become small reminders to carry stillness into daily life.',
    ],
    'community-service' => [
        'title'   => 'Community Service',
        'listed'  => true,
        'excerpt' => 'Extend the practice of compassion beyond the temple walls through meaningful volunteer opportunities.',
        'teaser'  => 'Extend the practice of compassion beyond the temple.',
        'image'   => 'static/1.jpg',
        'alt'     => 'Buddhist statues and a monk wearing an orange robe',
        'heading' => 'Compassion in Action',
        'intro'   => 'Meditation does not end when we rise from the cushion. True compassion shows itself in how we treat others, and our community service programs are a way to carry the teachings into daily life. From food drives and neighborhood clean-ups to visiting the elderly, every small act of kindness is a practice of generosity. Join us and turn the peace you cultivate here into care for the world around you.',
        'body'    => 'Each month our volunteers gather to serve meals, collect clothing, support local schools, and care for shared green spaces. You can give an afternoon or a few hours, whatever your schedule allows. Service is not about grand gestures; it is about showing up with kindness and without expectation. Many volunteers say they receive as much as they give, finding connection, gratitude, and a deeper sense of purpose along the way.',
    ],
    'discover-serenity' => [
        'title'   => 'Discover Serenity',
        'listed'  => false,
        'excerpt' => 'Join us in our tranquil temple for moments of calm.',
        'teaser'  => 'Join us in our tranquil temple for moments of calm.',
        'image'   => 'static/1.jpg',
        'alt'     => 'Peaceful Buddhist temple interior',
        'heading' => 'A Place to Rest the Mind',
        'intro'   => 'Serenity is not found by escaping the world, but by learning to be fully present within it. Our temple offers a quiet space where the mind can settle, the breath can deepen, and the noise of daily life can soften. Whether you come for an hour or an entire day, you are invited to rest here without any expectation.',
        'body'    => 'Our doors are open for silent sitting, guided meditation, and quiet walks through the temple gardens. Cushions, tea, and gentle guidance are always available. Visitors often leave feeling lighter, with a renewed sense of clarity they can bring back into their homes and work.',
    ],
    'dharma-talks' => [
        'title'   => 'Dharma Talks',
        'listed'  => false,
        'excerpt' => 'Explore the profound teachings of Buddhism with our monks.',
        'teaser'  => 'Explore the profound teachings of Buddhism with our monks.',
        'image'   => 'static/1.jpg',
        'alt'     => 'Buddhist monk meditating',
        'heading' => 'Wisdom for Everyday Life',
        'intro'   => 'The Buddha\'s teachings were never meant to stay on the page. In our Dharma talks, our teachers explore ideas such as impermanence, compassion, and the Middle Way, and show how they apply to modern challenges like stress, relationships, and work.',
        'body'    => 'Talks are held every week and are followed by open discussion and tea. Questions are always welcome, and you do not need any background in Buddhism to take part. Come with curiosity, and leave with something practical to try in your own life.',
    ],
    'harmony-in-motion' => [
        'title'   => 'Harmony in Motion',
        'listed'  => false,
        'excerpt' => 'Cultivate mindfulness through the graceful art of movement.',
        'teaser'  => 'Cultivate mindfulness through the graceful art of movement.',
        'image'   => 'static/1.jpg',
        'alt'     => 'Traditional Buddhist singing bowl',
        'heading' => 'Mindfulness Through Movement',
        'intro'   => 'Stillness can also be found in motion. Through slow walking meditation, gentle stretching, and mindful breathing, we learn to bring awareness into the body and let movement become a form of meditation.',
        'body'    => 'Our movement sessions are suitable for all ages and abilities. Each class begins with a short sound bath from the singing bowl, followed by flowing, unhurried practice. Participants often notice improved balance, easier breathing, and a calmer mind.',
    ],
];

// Slugs shown in the sidebar "Latest Posts"
$latest = ['discover-serenity', 'dharma-talks', 'harmony-in-motion', 'community-service'];
