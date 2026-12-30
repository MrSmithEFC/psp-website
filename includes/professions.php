<?php
/**
 * PROFESSIONS FIRST (Mr Smith 28 Dec 2026): visitors find an example website by what they do (plumber, florist), not by
 * the 25 categories. The categories are still there underneath: example numbers, folders and addresses never change, and
 * their short names are quiet headings over the professions.
 *
 * The list is includes/professions.json, refreshed from the one shared map by scripts/update-professions.py, plus any
 * job Mr Smith adds on his dashboard. Every profession has its own page, /websites-for/plumber (websites-for.php).
 */
require_once __DIR__ . '/example-lookup.php';
require_once __DIR__ . '/job-types.php';
require_once __DIR__ . '/job-match.php';

/** The quiet headings, with the professions shown before "Show all". Anything not on the list is skipped. */
const PSP_PROFESSION_GROUPS = [
    '01' => ['Construction', ['Builder', 'Bricklayer', 'Carpenter', 'Plasterer', 'Architect', 'Groundworker', 'Scaffolder', 'Extension builder']],
    '02' => ['Home trades', ['Plumber', 'Electrician', 'Roofer', 'Gas engineer', 'Painter and decorator', 'Locksmith', 'Tiler', 'Handyman']],
    '03' => ['Food and drink', ['Restaurant', 'Café', 'Pub', 'Takeaway', 'Bakery', 'Food truck', 'Fish and chip shop', 'Mobile caterer']],
    '04' => ['Hair', ['Hairdresser', 'Barber', 'Mobile hairdresser', 'Hair colourist', 'Hair extensions specialist', 'Afro hair specialist', 'Bridal hair stylist', 'Wig maker']],
    '05' => ['Beauty', ['Beauty salon', 'Nail technician', 'Make-up artist', 'Eyelash technician', 'Massage therapist', 'Aesthetics clinic', 'Mobile beautician', 'Brow specialist']],
    '06' => ['Shops and makers', ['Florist', 'Butcher', 'Jewellers', 'Clothes shop', 'Gift shop', 'Artist', 'Online shop', 'Bookshop']],
    '07' => ['Property', ['Estate agent', 'Letting agent', 'Landlord', 'Property developer', 'Mortgage broker', 'Property manager', 'Surveyor (property)', 'Auctioneer']],
    '08' => ['Dental', ['Dentist', 'Orthodontist', 'Cosmetic dentist', 'Dental hygienist', 'Emergency dentist', "Children's dentist", 'Dental technician', 'Denturist']],
    '09' => ['Legal', ['Solicitor', 'Family lawyer', 'Will writer', 'Barrister', 'Mediator', 'Employment lawyer', 'Immigration adviser', 'Notary']],
    '10' => ['Money and accounts', ['Accountant', 'Bookkeeper', 'Financial adviser', 'Insurance broker', 'Tax adviser', 'Virtual assistant', 'Payroll bureau', 'Auditor']],
    '11' => ['Fitness and sport', ['Personal trainer', 'Gym', 'Yoga teacher', 'Golf professional', 'Martial arts school', 'Dance school', 'Sports coach', 'Swimming teacher']],
    '12' => ['Places to stay and visit', ['Hotel', 'Bed and breakfast', 'Holiday let', 'Campsite', 'Tour guide', 'Travel agent', 'Wedding venue', 'Family attraction']],
    '13' => ['Health and care', ['Physiotherapist', 'Counsellor', 'Chiropractor', 'Podiatrist', 'Care home', 'Home care agency', 'Osteopath', 'Psychologist']],
    '14' => ['Cars and motors', ['Car garage', 'Mechanic', 'Mobile mechanic', 'Car dealer', 'Car valeter', 'MOT centre', 'Tyre fitter', 'Motorbike mechanic']],
    '15' => ['Cleaning and security', ['Cleaner', 'Window cleaner', 'Carpet cleaner', 'Oven cleaner', 'Laundrette', 'House clearance', 'Security company', 'Pressure washing']],
    '16' => ['Gardens and farming', ['Gardener', 'Landscaper', 'Tree surgeon', 'Farmer', 'Fencing contractor', 'Garden designer', 'Lawn care', 'Plant hire']],
    '17' => ['Photo, video and media', ['Photographer', 'Wedding photographer', 'Videographer', 'Influencer', 'Podcaster', 'Drone operator', 'Recording studio', 'Animator']],
    '18' => ['Weddings, events and performers', ['Wedding planner', 'DJ', 'Singer', 'Actor', 'Entertainer', 'Party hire', 'Funeral director', 'Celebrant']],
    '19' => ['Business and online', ['Business coach', 'Web designer', 'IT support', 'Consultant', 'Graphic designer', 'Recruitment agency', 'Author', 'Life coach']],
    '20' => ['Teaching and childcare', ['Tutor', 'Driving instructor', 'Music teacher', 'Nursery', 'Childminder', 'Nanny', 'Language teacher', 'First aid trainer']],
    '21' => ['Animals', ['Dog groomer', 'Dog walker', 'Vet', 'Dog trainer', 'Dog kennels', 'Cattery', 'Pet sitter', 'Equestrian centre']],
    '22' => ['Transport and removals', ['Removals company', 'Man and van', 'Taxi firm', 'Courier', 'Haulage company', 'Skip hire', 'Coach hire', 'Storage company']],
    '23' => ['Homes and interiors', ['Interior designer', 'Kitchen designer', 'Flooring company', 'Furniture maker', 'Blinds installer', 'Curtain maker', 'Upholsterer', 'Bathroom designer']],
    '24' => ['Charity and community', ['Charity', 'Church', 'Community group', 'Village hall', 'Animal rescue', 'Sports club (volunteer)', 'Youth club', 'Social club']],
    '25' => ['Tattoo and piercing', ['Tattoo artist', 'Tattoo studio', 'Piercing studio', 'Henna artist', 'Cosmetic tattooist', 'Laser tattoo removal']],
];

/** One-tap choices under the search box. */
const PSP_PROFESSION_POPULAR = ['Plumber', 'Electrician', 'Builder', 'Roofer', 'Hairdresser', 'Barber', 'Beauty salon', 'Café', 'Cleaner', 'Gardener', 'Car garage', 'Photographer', 'Personal trainer', 'Dog groomer', 'Florist', 'Accountant'];

/** Every profession, A to Z: n name, c category, w other words, s address, as (?as= code, or '' when not ready), made [codes]. */
function psp_professions(): array
{
    static $out = null;
    if ($out !== null) return $out;
    $map = [];
    foreach (psp_profession_map() as $j) $map[$j['n']] = $j;
    // Jobs whose own words are on this server now, so new ones join in as soon as the examples are uploaded.
    $words = array_flip(array_map(fn($f) => basename($f, '.js'), glob(dirname(__DIR__) . '/examples/_psp/as/[0-9][0-9]-*.js') ?: []));
    $out = [];
    foreach (psp_job_types()['list'] as $j) {
        $m = $map[$j['n']] ?? null;
        $slug = str_replace(' ', '-', PspJobMatch::plain($j['n']));   // cafe, childrens-dentist
        if ($slug === '' || isset($out[$slug])) continue;
        $cat = $m['c'] ?? $j['c'];
        $as = $cat . '-' . example_job_slug($j['n']);
        $out[$slug] = ['n' => $j['n'], 'c' => $cat, 'w' => $j['p'] ?? $j['w'], 's' => $slug, 'as' => !empty($m['o']) || isset($words[$as]) ? $as : '', 'made' => $m['m'] ?? []];
    }
    return $out;
}

/** Every example on this server: ['02-01' => ['code', 'name', 'url', 'thumb' or null], ...]. */
function psp_examples_here(): array
{
    static $out = null;
    if ($out !== null) return $out;
    $out = [];
    $root = dirname(__DIR__) . '/examples/';
    foreach (require __DIR__ . '/example-links.php' as $slug) {
        foreach (glob($root . $slug . '/[0-9][0-9]-[0-9][0-9]-*', GLOB_ONLYDIR) ?: [] as $dir) {
            $folder = basename($dir); $code = substr($folder, 0, 5);
            $thumb = '/examples/images/thumbs/' . $code . '.jpg';
            $out[$code] = ['code' => $code, 'name' => ucwords(str_replace('-', ' ', substr($folder, 6))), 'url' => '/examples/' . $slug . '/' . rawurlencode($folder) . '/',
                'thumb' => is_file(dirname(__DIR__) . $thumb) ? $thumb . '?v=' . filemtime(dirname(__DIR__) . $thumb) : null];
        }
    }
    ksort($out);
    return $out;
}

/**
 * How many example websites there are to look at: counted from the examples on this server, so the number on the pages
 * looks after itself when more are uploaded. Without the examples (a preview on a PC) it counts the list in templates.php.
 */
function psp_example_count(): int
{
    return count(psp_examples_here()) ?: count(require __DIR__ . '/templates.php');
}

/** Examples that serve several jobs and can open on the right one: profession => [example, address ending]. */
const PSP_PROFESSION_OPENS = [
    'Mosque' => ['24-11', '?for=mosque'], 'Temple' => ['24-11', '?for=hindu'], 'Tennis club' => ['24-12', '?for=tennis'],
    'Politician' => ['24-13', '?for=candidate'], 'Teacher' => ['19-18', '?who=teacher'],
];

/** The examples built just for this profession that are on this server, best first. */
function psp_profession_made(array $p): array
{
    $here = psp_examples_here();
    [$code, $end] = PSP_PROFESSION_OPENS[$p['n']] ?? ['', ''];
    $out = array_values(array_filter(array_map(fn($c) => $here[$c] ?? null, $p['made'])));
    foreach ($out as &$x) if ($x['code'] === $code) $x['url'] .= $end;
    return $out;
}

/**
 * Card pictures of the general designs taken as this profession (Mr Smith 29 Dec 2026: typing "window fitter" must not show
 * plumbers): examples/images/jobs-cards/<as>/<example>.webp. Returns [example => picture address]; empty when there are none.
 */
function psp_profession_cards(string $as): array
{
    $out = [];
    if ($as === '') return $out;
    foreach (glob(dirname(__DIR__) . '/examples/images/jobs-cards/' . $as . '/[0-9][0-9]-[0-9][0-9].webp') ?: [] as $f) {
        $out[basename($f, '.webp')] = '/examples/images/jobs-cards/' . $as . '/' . basename($f) . '?v=' . filemtime($f);
    }
    return $out;
}

/** The line under a profession in the search results. */
function psp_profession_line(array $p): string
{
    if (psp_profession_made($p)) return 'Has a website made for this job';
    return $p['as'] !== '' ? "See designs with this job's words and photos" : 'See designs that suit this job';
}

/** Professions matching what somebody typed: [[profession, score], ...]. 55 or more is a match. */
function psp_profession_search(string $typed, int $limit = 6): array
{
    $all = array_values(psp_professions());
    return array_map(fn($h) => [$all[$h['j']], $h['s']], (new PspJobMatch($all))->find($typed, $limit));
}
