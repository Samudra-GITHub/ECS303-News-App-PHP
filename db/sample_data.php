<?php
// STAGE 1 ONLY: placeholder articles so the homepage can be previewed
// before the database is connected. All names and events are fictional.
// In the next stage, get_articles() in functions.php will read MySQL instead.

$categories = [
    'world'      => 'World',
    'technology' => 'Technology',
    'business'   => 'Business',
    'education'  => 'Education',
    'sports'     => 'Sports',
];

// [headline, short summary] — six per category
$stories = [
    'world' => [
        ['Coastal nations agree to share early-warning data on storm surges', 'Twelve countries signed a pact on Tuesday that lets forecasters exchange live ocean readings, aiming to give coastal towns hours of extra notice.'],
        ['Border towns reopen markets after months of quiet negotiations', 'Traders returned to the old crossing at dawn as officials on both sides confirmed a temporary arrangement on customs checks.'],
        ['River restoration project brings fish back to a once-polluted delta', 'Ecologists counted nine species that had vanished from the delta for two decades, crediting a cleanup led by local fishing cooperatives.'],
        ['Summit ends with modest pledge on shared water management', 'Delegates described the outcome as a first step, with detailed targets postponed to a follow-up meeting next spring.'],
        ['Heritage city finishes a ten-year rebuild of its historic quarter', 'Craftspeople used traditional lime plaster and hand-cut stone to restore more than three hundred buildings.'],
        ['Aid convoys use new northern route as mountain pass clears', 'Relief agencies said the shorter road should cut delivery times by nearly a third before the winter freeze.'],
    ],
    'technology' => [
        ['Open-source group releases a faster, lighter browser engine', 'The project promises smoother scrolling on low-cost phones and says early benchmarks cut memory use by almost a fifth.'],
        ['Why more schools are teaching students to question AI answers', 'Teachers are building lessons around checking sources, spotting errors and understanding how chatbots can be confidently wrong.'],
        ['Chipmaker unveils battery-friendly processor for wearables', 'Engineers say the new design could stretch a smartwatch charge from two days to nearly a week.'],
        ['Cities trial solar-powered bus stops with free charging and Wi-Fi', 'Early users say the shelters feel safer at night, while planners watch for maintenance costs.'],
        ['Security researchers urge users to turn on passkeys this year', 'A new study finds accounts protected by passkeys were far less likely to be taken over than those using passwords alone.'],
        ['Student team builds low-cost sensor to track classroom air quality', 'The device costs less than a school lunch and posts live carbon dioxide readings to a simple web page.'],
    ],
    'business' => [
        ['Retail sales edge up as shoppers favour local brands', 'Analysts say small independent labels gained ground this quarter, helped by faster delivery and loyalty schemes.'],
        ['Central bank holds rates steady, signals patience on inflation', 'Policymakers said price growth is cooling but warned that food costs remain a risk for households.'],
        ['Start-up funding shifts toward climate and health technology', 'Investors are backing fewer apps and more hardware, according to a quarterly survey of early-stage deals.'],
        ['Small bakeries band together to buy flour in bulk', 'A cooperative of forty shops says shared purchasing has lowered costs and kept neighbourhood prices steady.'],
        ['Port traffic recovers, easing pressure on delivery times', 'Shipping data show container waits are back to pre-disruption levels at most major terminals.'],
        ['Remote work is reshaping what offices are built to do', 'Landlords are converting rows of desks into meeting hubs, studios and quiet rooms for focused work.'],
    ],
    'education' => [
        ['University opens free evening courses for working adults', 'More than two thousand people enrolled in the first week, with data skills and writing among the most popular subjects.'],
        ['Reading scores rise after schools extend library hours', 'Researchers linked the gains to evening and weekend access, especially for students without books at home.'],
        ['New exam format to reward project work over memorisation', 'Education officials say final marks will include a supervised research task starting from the next academic year.'],
        ['Teachers share the study habits that actually help', 'Short daily practice, self-testing and sleep beat all-night cramming, according to a panel of experienced educators.'],
        ['Rural school wins national prize for its science garden', 'Pupils run weather stations, compost bins and a seed library, turning a bare courtyard into a living lab.'],
        ['Scholarship fund doubles support for first-generation students', 'The expanded programme will also fund laptops and mentoring for students who are the first in their families to attend university.'],
    ],
    'sports' => [
        ['Late goal sends underdogs into the cup final', 'A thirty-yard strike in the ninetieth minute stunned the favourites and sent the small-town club to its first final.'],
        ['Young sprinter breaks the national record at regional games', 'The nineteen-year-old shaved a tenth of a second off a mark that had stood for eleven years.'],
        ['Marathon organisers add a wheelchair and walking category', 'Registration for the new categories opened this week, with organisers promising prize money equal to every other division.'],
        ['Coach praises team depth after sixth straight win', 'Four substitutes scored or assisted in the match, a sign the squad is peaking at the right moment.'],
        ['Community courts bring basketball to neighbourhoods without gyms', 'Volunteers painted lines and installed hoops on unused car parks, drawing crowds every evening.'],
        ['Swimmers prepare for a packed season of national trials', 'Training camps begin next month with a focus on turns and underwater technique, long a weakness for the squad.'],
    ],
];

$authors = ['Aarav Menon', 'Priya Nair', 'Daniel Okafor', 'Sofia Alvarez', 'Meera Kapoor', 'Tomás Reyes', 'Hana Suzuki'];

// Build the $sample_articles list. Categories take turns so the newest
// stories come from different sections (like a real front page).
$sample_articles = [];
$id = 1;
for ($i = 0; $i < 6; $i++) {
    foreach ($categories as $slug => $name) {
        [$title, $excerpt] = $stories[$slug][$i];
        $sample_articles[] = [
            'id'           => $id,
            'title'        => $title,
            'excerpt'      => $excerpt,
            'category'     => $slug,
            'author'       => $authors[$id % count($authors)],
            'published_at' => date('Y-m-d H:i:s', strtotime('-' . (12 + ($id - 1) * 55) . ' minutes')),
            'image'        => 'assets/img/' . $slug . '-' . (($i % 2) + 1) . '.svg',
            'is_breaking'  => in_array($id, [1, 3, 7, 12], true) ? 1 : 0,
            'views'        => 900 + (($id * 7919) % 4000),
        ];
        $id++;
    }
}
