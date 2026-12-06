<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private string $slug = 'window-adv-hearakah-mass-wedding-riyadh';

    public function up(): void
    {
        $blog = DB::table('blogs')->where('slug', $this->slug)->first();
        if (!$blog) {
            return;
        }

        $exists = DB::table('blog_translations')
            ->where('blog_id', $blog->id)
            ->where('locale', 'en')
            ->exists();

        $data = [
            'title'            => 'Window Advertising Agency Supports Riyadh\'s 15th Mass Wedding for the Hearakah Association',
            'description'      => $this->getEnglishContent(),
            'keywords'         => 'Hearakah mass wedding Riyadh,window advertising agency,event signage Riyadh,event production Saudi Arabia,mass wedding event setup,directional signage events,conference production Riyadh,event printing Saudi Arabia',
            'meta_title'       => 'Window Advertising Agency at Hearakah\'s 15th Mass Wedding in Riyadh',
            'meta_description' => 'Window Advertising Agency contributed the event signage, printing, and badging for the 15th mass wedding of 112 couples, held in Riyadh under the patronage of the Deputy Emir of Riyadh Region.',
        ];

        if ($exists) {
            DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', 'en')
                ->update($data);
        } else {
            DB::table('blog_translations')->insert(array_merge($data, [
                'blog_id' => $blog->id,
                'locale'  => 'en',
            ]));
        }
    }

    public function down(): void
    {
        $blog = DB::table('blogs')->where('slug', $this->slug)->first();
        if ($blog) {
            DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', 'en')
                ->delete();
        }
    }

    private function getEnglishContent(): string
    {
        return <<<'HTML'
<blockquote>
<h3>112 couples married under the patronage of the Deputy Emir of Riyadh Region</h3>
<p>Drawing on more than 25 years of experience in advertising and event production, <strong>Window Advertising Agency</strong> contributed a range of advertising and organizational support work to the 15th mass wedding ceremony organized by the Hearakah Association for Adults with Physical Disabilities, celebrating the marriage of 112 couples under the patronage of His Royal Highness Prince Mohammed bin Abdulrahman bin Abdulaziz Al Saud, Deputy Emir of Riyadh Region and Honorary Vice President of the Association.</p>
</blockquote>

<p>The occasion coincided with International Day of Persons with Disabilities 2026 and was held across two separate ceremonies: a women's ceremony on Wednesday, December 2, 2026, at the Madareem Crown Hotel, and a men's ceremony on Thursday, December 3, 2026, at the Sofitel Riyadh on Prince Turki Street. Running two ceremonies of this scale called for close coordination between the organizer and its service providers, from visual-identity planning through to the finest advertising details at both venues.</p>

<h2>About the 15th Mass Wedding and the Hearakah Association</h2>

<p>The Hearakah Association for Adults with Physical Disabilities is one of Saudi Arabia's leading charitable organizations dedicated to supporting and empowering people with physical disabilities, and it regularly runs social and humanitarian initiatives aimed at strengthening their inclusion in society. The mass wedding is one of its flagship annual programs, giving dozens of couples the chance to celebrate their wedding as part of a dignified, fully organized group ceremony — without having to bear the cost and logistics of planning an independent one.</p>

<p>That this 15th edition brought together 112 couples in a single occasion speaks to how much the program has grown year after year, and its timing alongside International Day of Persons with Disabilities 2026 adds an extra layer of meaning, placing disability rights and inclusion in the public spotlight at exactly that moment. The patronage of Prince Mohammed bin Abdulrahman bin Abdulaziz Al Saud, Deputy Emir of Riyadh Region and Honorary Vice President of the Association, underscores the level of official recognition this initiative has earned among the region's social events.</p>

<h2>Window's Contribution to the Event</h2>

<p>Window's contribution covered a set of advertising elements, printed materials, and directional signage that reinforced the event's visual identity, helped organize guest flow, and presented both ceremonies in the way their occasion deserved. Because the event spanned two separate venues on two consecutive days, careful coordination in design and execution was essential to keep the visual identity consistent across both locations despite their different settings. The agency's work included:</p>

<ol>
<li><strong>Event Signage</strong> — Producing and installing signage for the occasion that reinforced the event's identity and introduced it across the venues, from hotel entrances through to the main reception halls.</li>
<li><strong>Parking &amp; Directional Signage</strong> — Fabricating directional and wayfinding signs for parking areas and circulation routes, helping guests reach their destinations and move through the venue with ease — a critical element for an event receiving this volume of guests within a limited window of time.</li>
<li><strong>Event Printing</strong> — Producing printed materials and informational pieces used in the event's organizational setup, in line with the occasion's requirements and visual identity, covering material directed at both guests and the organizing team.</li>
<li><strong>Event Badges</strong> — Preparing identification cards and badges used for organizational purposes, helping distinguish attendees, the working team, and volunteers, and easing coordination across a large venue receiving significant numbers of guests.</li>
<li><strong>Supporting Advertising &amp; Visual Elements</strong> — Producing additional advertising pieces that integrated with the event's visual identity and supported the overall look and attendee experience, from the moment guests arrived at the venue through to the end of the occasion.</li>
</ol>

<h2>Event &amp; Conference Production in Riyadh</h2>

<p>This contribution reflects Window Advertising Agency's broader experience in producing events, conferences, celebrations, and festivals, offering advertising and production solutions to government entities, companies, and event organizers — whether the occasion is corporate, social, or humanitarian, like the Hearakah ceremony. Window's event-production services include:</p>

<ul>
<li>Designing and producing signage for events and conferences</li>
<li>Fabricating parking and directional/wayfinding signage</li>
<li>Printing and producing informational materials for events</li>
<li>Designing and preparing badges and identification cards</li>
<li>Producing backdrops, stage backgrounds, and photo platforms</li>
<li>Fabricating exhibition booths and stands for trade shows and conferences</li>
<li>Preparing promotional stands and display units</li>
<li>Applying visual identity and advertising elements across event venues</li>
<li>Producing signage for festivals and official and private celebrations</li>
<li>Producing advertising materials for institutional occasions and community events</li>
</ul>

<p>Window delivers its services according to each project's needs — from requirements study and design, through printing, fabrication, and production, to on-site execution and installation. This end-to-end approach lets the agency handle events of very different scales, from a small private celebration to a major occasion spanning two days and two venues, as with this 15th mass wedding.</p>

<h2>Why Humanitarian Events Need a Specialized Production Partner</h2>

<p>Humanitarian and community events, such as mass weddings, differ from commercial occasions in the sensitivity they demand — attendees often include groups who need particular care in how routes, signage, and the overall arrival experience are designed. This is where a production partner with prior experience at this scale matters: one able to translate the organizer's requirements into precise, on-the-ground preparations within a tight timeframe, without compromising execution quality.</p>

<p>Coordinating two ceremonies on consecutive days and at two venues, as with the Hearakah event, also requires the operational capacity to manage several locations at once while keeping visual identity and quality consistent across them — something Window aims to deliver for its government, charitable-association, and corporate clients alike.</p>

<h2>Window Advertising Agency: 25+ Years of Experience</h2>

<p>Window Advertising Agency has more than 25 years of experience in the advertising sector, delivering integrated solutions across design, production, execution, and installation through a team specialized in a wide range of advertising disciplines. The agency's services span event and conference setup, exhibition booth and stand fabrication, signage and wayfinding production, digital and offset printing, promotional gifts, flags and flagpoles, raised and dimensional lettering, and visual identity and graphic design, among other advertising services.</p>

<p>Window places equal emphasis on design quality, execution precision, and attention to detail, delivering work that fits each client's identity and the requirements of each project site. In practice, that means the agency's role isn't limited to isolated advertising elements — it extends to planning the entire guest experience, from the first directional sign at the entrance to the last visual detail inside the hall.</p>

<h2>Contributing to Community Events &amp; Social Responsibility</h2>

<p>Window Advertising Agency takes pride in supporting the advertising work behind community and humanitarian occasions, and believes in the importance of integrating efforts between organizing bodies and specialized service providers — helping events come across in a way that honors their message and goals. The agency views this kind of participation as part of its role toward the community, not simply a passing production project.</p>

<p>Window's participation in preparing the Hearakah Association's 15th mass wedding is among the work the agency is especially proud of, given the occasion's humanitarian and social value, and its positive role in supporting people with physical disabilities and strengthening their participation in society. Window hopes to continue providing this kind of production support to charitable associations and non-profit organizations for their future occasions.</p>

<h2>Frequently Asked Questions on Humanitarian Event Production</h2>

<h3>Does Window work with charitable associations and non-profit organizations?</h3>
<p>Yes. The agency serves charitable associations, government entities, and companies alike, adapting to each organization's needs and its event's requirements.</p>

<h3>How does Window handle an event held across more than one venue or day?</h3>
<p>Through advance planning of a unified visual identity and by assigning execution teams across locations, keeping quality and appearance consistent at every venue.</p>

<h3>What's different about signage for large-scale events versus standard buildings?</h3>
<p>Large events such as a mass wedding need extra planning for circulation routes and parking signage because of the high attendee volume, unlike the fixed signage in ordinary buildings.</p>

<h3>Can Window handle an event's full visual identity from concept through installation?</h3>
<p>Yes — the agency's services cover requirements study and design, printing and fabrication, and execution and installation on-site.</p>

<blockquote>
<h3>Looking for an Advertising Agency Specialized in Event &amp; Conference Production?</h3>
<p>If you're looking for an advertising agency in Riyadh that specializes in producing events, conferences, celebrations, and festivals, Window Advertising Agency offers a wide range of advertising and production services tailored to the needs of companies, institutions, charitable associations, and event organizers. From advertising and directional signage, printed materials, and badges, to backdrops, display stands, and exhibition booth fabrication, Window provides end-to-end solutions — from concept and design through production and installation — for any occasion, regardless of its size or number of venues.</p>
<p><a href="https://windowadv.com/en/contacts">Contact us for a quote</a></p>
</blockquote>
HTML;
    }
};
