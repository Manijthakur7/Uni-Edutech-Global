<?php
/* Site data for Uni Edutech: the admission partner universities (real institutions),
   with facts from their official websites. Exam dates are tentative.
   Edit this file to change universities, fees, packages, news or contact details.
   Each partner's computed fields (streams, lowest fee, "about" text, rank) are built in includes/bootstrap.php. */
defined('UE_APP') || exit;

return [
  'brand' => [
    'name' => 'Uni Edutech',
    'tagline' => 'Find the right college. We\'ll handle the rest.',
    'phone' => '+91 75288 64087',
    'email' => 'info@uniedutech.com',
    'address' => 'Your office address, City, State'
  ],
  'admissionSession' => '2027-28',
  'streams' => [
    ['id' => 'engineering', 'name' => 'Engineering', 'icon' => '⚙️'],
    ['id' => 'management', 'name' => 'Management', 'icon' => '📊'],
    ['id' => 'medical', 'name' => 'Medical', 'icon' => '🩺'],
    ['id' => 'commerce', 'name' => 'Commerce', 'icon' => '💼'],
    ['id' => 'science', 'name' => 'Science', 'icon' => '🔬'],
    ['id' => 'law', 'name' => 'Law', 'icon' => '⚖️'],
    ['id' => 'design', 'name' => 'Design', 'icon' => '🎨'],
    ['id' => 'computer', 'name' => 'Computer Applications', 'icon' => '💻'],
    ['id' => 'arts', 'name' => 'Arts & Humanities', 'icon' => '📚']
  ],
  'courses' => [
    [
      'name' => 'B.Tech',
      'full' => 'Bachelor of Technology',
      'stream' => 'engineering',
      'level' => 'UG',
      'years' => 4,
      'exams' => ['JEE Main', 'BITSAT', 'MHT CET']
    ],
    ['name' => 'M.Tech', 'full' => 'Master of Technology', 'stream' => 'engineering', 'level' => 'PG', 'years' => 2, 'exams' => ['GATE']],
    [
      'name' => 'Diploma (Engg.)',
      'full' => 'Diploma in Engineering',
      'stream' => 'engineering',
      'level' => 'Diploma',
      'years' => 3,
      'exams' => []
    ],
    [
      'name' => 'MBA',
      'full' => 'Master of Business Administration',
      'stream' => 'management',
      'level' => 'PG',
      'years' => 2,
      'exams' => ['CAT', 'MAT', 'XAT']
    ],
    [
      'name' => 'BBA',
      'full' => 'Bachelor of Business Administration',
      'stream' => 'management',
      'level' => 'UG',
      'years' => 3,
      'exams' => ['CUET UG']
    ],
    ['name' => 'Executive MBA', 'full' => 'Executive MBA', 'stream' => 'management', 'level' => 'PG', 'years' => 1, 'exams' => []],
    ['name' => 'BDS', 'full' => 'Bachelor of Dental Surgery', 'stream' => 'medical', 'level' => 'UG', 'years' => 5, 'exams' => ['NEET UG']],
    ['name' => 'B.Sc Nursing', 'full' => 'B.Sc in Nursing', 'stream' => 'medical', 'level' => 'UG', 'years' => 4, 'exams' => ['NEET UG']],
    ['name' => 'B.Pharm', 'full' => 'Bachelor of Pharmacy', 'stream' => 'medical', 'level' => 'UG', 'years' => 4, 'exams' => ['MHT CET']],
    ['name' => 'B.Com', 'full' => 'Bachelor of Commerce', 'stream' => 'commerce', 'level' => 'UG', 'years' => 3, 'exams' => ['CUET UG']],
    ['name' => 'M.Com', 'full' => 'Master of Commerce', 'stream' => 'commerce', 'level' => 'PG', 'years' => 2, 'exams' => []],
    ['name' => 'B.Sc', 'full' => 'Bachelor of Science', 'stream' => 'science', 'level' => 'UG', 'years' => 3, 'exams' => ['CUET UG']],
    ['name' => 'M.Sc', 'full' => 'Master of Science', 'stream' => 'science', 'level' => 'PG', 'years' => 2, 'exams' => []],
    ['name' => 'LLB', 'full' => 'Bachelor of Laws', 'stream' => 'law', 'level' => 'UG', 'years' => 3, 'exams' => []],
    ['name' => 'BA LLB', 'full' => 'BA LLB (Integrated)', 'stream' => 'law', 'level' => 'UG', 'years' => 5, 'exams' => ['CLAT']],
    ['name' => 'LLM', 'full' => 'Master of Laws', 'stream' => 'law', 'level' => 'PG', 'years' => 1, 'exams' => ['CLAT']],
    ['name' => 'B.Des', 'full' => 'Bachelor of Design', 'stream' => 'design', 'level' => 'UG', 'years' => 4, 'exams' => ['NID DAT']],
    ['name' => 'M.Des', 'full' => 'Master of Design', 'stream' => 'design', 'level' => 'PG', 'years' => 2, 'exams' => ['NID DAT']],
    [
      'name' => 'BCA',
      'full' => 'Bachelor of Computer Applications',
      'stream' => 'computer',
      'level' => 'UG',
      'years' => 3,
      'exams' => ['CUET UG']
    ],
    ['name' => 'MCA', 'full' => 'Master of Computer Applications', 'stream' => 'computer', 'level' => 'PG', 'years' => 2, 'exams' => []],
    ['name' => 'BA', 'full' => 'Bachelor of Arts', 'stream' => 'arts', 'level' => 'UG', 'years' => 3, 'exams' => ['CUET UG']],
    ['name' => 'MA', 'full' => 'Master of Arts', 'stream' => 'arts', 'level' => 'PG', 'years' => 2, 'exams' => []]
  ],
  'exams' => [
    [
      'id' => 'jee-main',
      'name' => 'JEE Main',
      'full' => 'Joint Entrance Examination (Main)',
      'stream' => 'engineering',
      'level' => 'National',
      'mode' => 'Online (CBT)',
      'applyBy' => 'Nov 2026',
      'examDate' => 'Jan & Apr 2027',
      'result' => 'Feb & Apr 2027'
    ],
    [
      'id' => 'jee-advanced',
      'name' => 'JEE Advanced',
      'full' => 'Joint Entrance Examination (Advanced)',
      'stream' => 'engineering',
      'level' => 'National',
      'mode' => 'Online (CBT)',
      'applyBy' => 'May 2027',
      'examDate' => 'May 2027',
      'result' => 'Jun 2027'
    ],
    [
      'id' => 'bitsat',
      'name' => 'BITSAT',
      'full' => 'BITS Admission Test',
      'stream' => 'engineering',
      'level' => 'University',
      'mode' => 'Online (CBT)',
      'applyBy' => 'Apr 2027',
      'examDate' => 'May–Jun 2027',
      'result' => 'Jun 2027'
    ],
    [
      'id' => 'mht-cet',
      'name' => 'MHT CET',
      'full' => 'Maharashtra Common Entrance Test',
      'stream' => 'engineering',
      'level' => 'State',
      'mode' => 'Online (CBT)',
      'applyBy' => 'Feb 2027',
      'examDate' => 'Apr–May 2027',
      'result' => 'Jun 2027'
    ],
    [
      'id' => 'gate',
      'name' => 'GATE',
      'full' => 'Graduate Aptitude Test in Engineering',
      'stream' => 'engineering',
      'level' => 'National',
      'mode' => 'Online (CBT)',
      'applyBy' => 'Oct 2026',
      'examDate' => 'Feb 2027',
      'result' => 'Mar 2027'
    ],
    [
      'id' => 'neet-ug',
      'name' => 'NEET UG',
      'full' => 'National Eligibility cum Entrance Test (UG)',
      'stream' => 'medical',
      'level' => 'National',
      'mode' => 'Offline (Pen & Paper)',
      'applyBy' => 'Mar 2027',
      'examDate' => 'May 2027',
      'result' => 'Jun 2027'
    ],
    [
      'id' => 'cat',
      'name' => 'CAT',
      'full' => 'Common Admission Test',
      'stream' => 'management',
      'level' => 'National',
      'mode' => 'Online (CBT)',
      'applyBy' => 'Sep 2026',
      'examDate' => 'Nov 2026',
      'result' => 'Jan 2027'
    ],
    [
      'id' => 'xat',
      'name' => 'XAT',
      'full' => 'Xavier Aptitude Test',
      'stream' => 'management',
      'level' => 'National',
      'mode' => 'Online (CBT)',
      'applyBy' => 'Dec 2026',
      'examDate' => 'Jan 2027',
      'result' => 'Jan 2027'
    ],
    [
      'id' => 'mat',
      'name' => 'MAT',
      'full' => 'Management Aptitude Test',
      'stream' => 'management',
      'level' => 'National',
      'mode' => 'Online / Paper',
      'applyBy' => 'Rolling',
      'examDate' => 'Feb, May, Sep, Dec',
      'result' => 'Within 2 weeks'
    ],
    [
      'id' => 'cuet-ug',
      'name' => 'CUET UG',
      'full' => 'Common University Entrance Test (UG)',
      'stream' => 'arts',
      'level' => 'National',
      'mode' => 'Online (CBT)',
      'applyBy' => 'Mar 2027',
      'examDate' => 'May–Jun 2027',
      'result' => 'Jul 2027'
    ],
    [
      'id' => 'clat',
      'name' => 'CLAT',
      'full' => 'Common Law Admission Test',
      'stream' => 'law',
      'level' => 'National',
      'mode' => 'Offline (Pen & Paper)',
      'applyBy' => 'Nov 2026',
      'examDate' => 'Dec 2026',
      'result' => 'Dec 2026'
    ],
    [
      'id' => 'nid-dat',
      'name' => 'NID DAT',
      'full' => 'NID Design Aptitude Test',
      'stream' => 'design',
      'level' => 'National',
      'mode' => 'Offline',
      'applyBy' => 'Nov 2026',
      'examDate' => 'Jan 2027',
      'result' => 'Mar 2027'
    ]
  ],
  'cities' => [
    ['name' => 'Jalandhar', 'img' => 'images/hero-lpu.jpg'],
    ['name' => 'Solan', 'img' => 'images/uni-shoolini.jpg'],
    ['name' => 'Delhi NCR', 'img' => 'images/uni-bennett.jpg'],
    ['name' => 'Online', 'img' => 'images/uni-muj.jpg']
  ],
  'partners' => [
    [
      'id' => 'lpu',
      'name' => 'Lovely Professional University (LPU)',
      'city' => 'Phagwara',
      'cityGroup' => 'Jalandhar',
      'state' => 'Punjab',
      'type' => 'Private',
      'estd' => 2005,
      'approvals' => ['UGC', 'NAAC A++', 'BCI', 'PCI', 'COA', 'NCTE', 'NBA'],
      'ranking' => 'NIRF 2025: #31 among universities · THE World University Rankings 2027: 4th in India',
      'website' => 'https://www.lpu.in/',
      'placement' => [
        'avg' => 7.4,
        'high' => 250,
        'pct' => 86,
        'avgLabel' => 'Median package (UG 4-year, NIRF 2025 data, 2023-24 batch)',
        'avgShort' => 'Median (UG 4-yr)'
      ],
      'placementNote' => 'From lpu.in/placements.php: 3000+ LPU students secured packages of ₹10 Lakh to ₹2.5 Crore (batches 2021 to 2026); the average salary of the top 25% placed students is ₹10.23 Lakh; 2225+ recruiters and 6000+ offers from Fortune 500 companies. The LPU home page also mentions packages of up to ₹3 Crore (overseas). LPU does not publish an overall average package. Median ₹7.4 LPA and 86% placed (4,417 of 5,150) are for 4-year UG graduates of 2023-24, from LPU’s NIRF 2025 data as reported by Collegedunia; the 2-year PG median was ₹6.3 LPA (we could not open the NIRF file itself).',
      'placementSource' => 'https://www.lpu.in/placements.php',
      'facts' => [
        ['NAAC grade', 'A++ (CGPA 3.68)'],
        ['ARIIA (innovation)', '3rd in India'],
        ['Students', '30,000+ incl. 3,000+ international'],
        ['Total programmes at the university', '150+ across 40+ disciplines'],
        ['Recruiters', '2,225+'],
        ['Avg. of top 25% placed', '₹10.23 LPA'],
        ['Campus address', 'Jalandhar-Delhi G.T. Road, Phagwara, Punjab 144411'],
        ['LPU helpline', '01824-517000 / 01824-404404']
      ],
      'admissionNote' => 'LPUNEST (LPU National Entrance and Scholarship Test) decides eligibility and scholarship for most programmes; it can be taken online from home or at a test centre. JEE Main and CUET scores are also accepted for some programmes. A typical B.Tech requirement is 60% in 10+2 with Physics, Mathematics and English. Scholarships of 30% to 50% of the programme fee are given on LPUNEST score, and on 10+2 marks (75% and above); 7 out of 10 students get a scholarship. A seat can be reserved provisionally with ₹10,000, adjusted against the semester fee.',
      'feeSource' => 'https://www.lpu.in/programmes/',
      'exams' => ['LPUNEST'],
      'feeNote' => 'LPU publishes fees per semester; first-year fee shown = 2 semesters, before LPUNEST and other scholarships. Exam fee (₹5,000 per semester) and hostel are extra. LPU currently shows its Admission 2026 fees and says the 2027 fees will be updated soon.',
      'img' => 'images/hero-lpu.jpg',
      'photoCredit' => ['LPU campus, Phagwara. Photo: Dhiraj Chouhan / Unsplash', 'https://unsplash.com/'],
      'courses' => [['B.Tech', 320000], ['MBA', 440000], ['BBA', 160000], ['BCA', 160000]]
    ],
    [
      'id' => 'shoolini',
      'name' => 'Shoolini University',
      'city' => 'Solan',
      'cityGroup' => 'Solan',
      'state' => 'Himachal Pradesh',
      'type' => 'Private',
      'estd' => 2009,
      'approvals' => ['UGC', 'NAAC A+', 'BCI', 'PCI', 'NBA'],
      'ranking' => 'QS World University Rankings 2027: #452 globally, No.1 private university in India · NIRF 2025: #69 among universities',
      'website' => 'https://shooliniuniversity.com/',
      'placement' => [
        'avg' => 4.5,
        'high' => 42,
        'pct' => 54,
        'avgLabel' => 'Median package (UG 4-year, NIRF 2026 data, 2024-25 batch)',
        'avgShort' => 'Median (UG 4-yr)'
      ],
      'placementNote' => 'From shooliniuniversity.com: 900+ unique recruiters and 5000+ placements across all disciplines (recruiters include Airtel, HDFC Bank, Kotak Bank, Nestle, Genpact, Decathlon, Jio and Zomato). The highest recorded package is ₹42 LPA (B.Tech CSE, at Algo8), as stated on the university’s B.Tech CSE pages. From Shoolini’s official NIRF 2026 data (2024-25 graduates): 4-year UG median ₹4.5 LPA with 191 of 356 placed (54%); 2-year PG median ₹4.8 LPA with 290 of 441 placed; 3-year UG median ₹3.5 LPA. Many other graduates went for higher studies.',
      'placementSource' => 'https://shooliniuniversity.com/nirf',
      'facts' => [
        ['NAAC grade', 'A+'],
        ['THE World University Rankings 2027', 'No.3 in India (451-500 globally)'],
        ['NIRF 2025 Pharmacy', '#44 in India'],
        ['Total programmes at the university', '150+'],
        ['Research', '1,900+ patents filed; 250+ international collaborations'],
        ['Recruiters', '900+'],
        ['Campus address', 'Solan-Oachghat-Kumarhatti Highway, Bajhol, Himachal Pradesh 173229'],
        ['Admissions helpline', '+91 70180 07000 · admissions@shooliniuniversity.com']
      ],
      'admissionNote' => 'Admission is on merit or on entrance scores (SAT India, JEE Main, CUET, NEET, CAT, MAT); Shoolini also runs its own SU-SAT test for select courses. Apply online and pay the application fee; there are three admission rounds a year, and a firm offer is possible on NEET, JEE, CLAT or SAT scores before board results. Enrolment is confirmed by paying the first-semester fee. About 500 merit, need or merit-cum-need scholarships (10% to 100% tuition waiver) are given each year.',
      'feeSource' => 'https://shooliniuniversity.com/shoolini-university-fee-structure',
      'exams' => [],
      'feeNote' => 'Fees shown are for students from outside Himachal Pradesh (HP and J&K domicile fees are lower): 2 semesters of the 2026-27 fee, before scholarships. Tuition rises 5% a year; a refundable ₹10,000 academic security deposit is charged once. Shoolini’s website now shows the 2027-28 fees, which are higher; ask our counsellor for the fee of your session.',
      'img' => 'images/uni-shoolini.jpg',
      'photoCredit' => [
        'Shoolini University campus, Solan. Photo: Dreamz abhi, CC BY-SA 4.0',
        'https://commons.wikimedia.org/wiki/File:Sholini_university_campus_2.jpg'
      ],
      'courses' => [
        ['B.Tech', 253000],
        ['MBA', 433500],
        ['BBA', 117500],
        ['BCA', 154000],
        ['MCA', 178500],
        ['B.Com', 150500],
        ['B.Sc', 181000],
        ['B.Pharm', 193000],
        ['BA', 140000],
        ['BA LLB', 156000],
        ['LLB', 145000],
        ['B.Des', 239500]
      ]
    ],
    [
      'id' => 'bennett',
      'name' => 'Bennett University',
      'city' => 'Greater Noida',
      'cityGroup' => 'Delhi NCR',
      'state' => 'Uttar Pradesh',
      'type' => 'Private',
      'estd' => 2016,
      'approvals' => ['UGC'],
      'ranking' => 'Established by The Times Group',
      'website' => 'https://www.bennett.edu.in/',
      'feeSource' => 'https://www.bennett.edu.in/admission/fee-structure/',
      'placement' => [
        'avg' => 11.1,
        'high' => 62,
        'pct' => null,
        'avgLabel' => 'Average package (B.Tech, 2025)',
        'avgShort' => 'Avg. (B.Tech 2025)',
        'highLabel' => 'Highest package (domestic, 2025)'
      ],
      'placementNote' => 'Bennett’s website could not be read by our system, so these 2025 figures are as reported by Shiksha: highest domestic package ₹62 LPA and B.Tech average ₹11.1 LPA. An international offer of ₹1.37 Crore (2023) is also reported. Confirm with Bennett’s official placement report.',
      'placementSource' => 'https://www.shiksha.com/university/bennett-university-greater-noida-48472/placement',
      'exams' => [],
      'feeNote' => 'Year-1 tuition from the official 2026-27 fee structure. A one-time registration fee (₹45,000 for most programmes), hostel (from ₹1,70,000 a year) and other charges are extra. Fees are subject to revision as per university policy.',
      'img' => 'images/uni-bennett.jpg',
      'photoCredit' => [
        'Bennett University campus, Greater Noida (aerial). Photo: Rohitsoniverma, CC BY-SA 4.0',
        'https://commons.wikimedia.org/wiki/File:BU_DRONE_IMAGE_-2.jpg'
      ],
      'courses' => [
        ['B.Tech', 380000],
        ['BBA', 308000],
        ['BCA', 180000],
        ['BA LLB', 360000],
        ['B.Des', 550000],
        ['B.Sc', 175000],
        ['BA', 325000],
        ['LLM', 150000]
      ]
    ],
    [
      'id' => 'online-manipal',
      'name' => 'Manipal University Jaipur (MUJ) – Online',
      'city' => 'Online',
      'cityGroup' => 'Online',
      'state' => 'Pan India',
      'type' => 'Private',
      'estd' => 2011,
      'approvals' => ['UGC-entitled', 'NAAC A+'],
      'ranking' => 'Online degrees from Manipal University Jaipur, NAAC A+ accredited',
      'website' => 'https://www.onlinemanipal.com/',
      'feeSource' => 'https://www.onlinemanipal.com/institution/manipal-university-jaipur',
      'exams' => [],
      'online' => true,
      'placementNote' => 'Online degree programme: Online Manipal offers placement assistance (job portal, career workshops), but no highest or average package is published for online learners.',
      'placementSource' => 'https://www.onlinemanipal.com/',
      'feeNote' => 'Online programmes. Fee shown = total programme fee ÷ years (MBA ₹1,84,000 over 2 years; BBA and BCA ₹1,44,000 over 3 years; MCA ₹1,64,000 over 2 years; B.Com ₹1,05,000 over 3 years). Some specialisations cost less; a ₹500 application fee applies; discounts for paying the full fee upfront. Confirm the current fee with Online Manipal before applying.',
      'img' => 'images/uni-muj.jpg',
      'photoCredit' => [
        'Manipal University Jaipur campus. Photo: Aditya Kumar / Unsplash',
        'https://unsplash.com/photos/white-concrete-building-under-blue-sky-during-daytime-RUPpRqsNjHk'
      ],
      'courses' => [['MBA', 92000], ['BBA', 48000], ['BCA', 48000], ['MCA', 82000], ['B.Com', 35000]]
    ],
    [
      'id' => 'smu-online',
      'name' => 'Sikkim Manipal University (SMU) – Online',
      'city' => 'Online',
      'cityGroup' => 'Online',
      'state' => 'Pan India',
      'type' => 'Private',
      'estd' => 1995,
      'approvals' => ['UGC-entitled', 'NAAC A+'],
      'ranking' => 'Online degrees from Sikkim Manipal University through Online Manipal, NAAC A+ accredited',
      'website' => 'https://www.onlinemanipal.com/institution/sikkim-manipal-university',
      'feeSource' => 'https://www.onlinemanipal.com/institution/sikkim-manipal-university',
      'exams' => [],
      'online' => true,
      'placementNote' => 'Online degree programme: Online Manipal offers placement assistance (job portal, career workshops), but no highest or average package is published for online learners.',
      'placementSource' => 'https://www.onlinemanipal.com/',
      'feeNote' => 'Online programmes. Fee shown = total programme fee ÷ years (MBA ₹1,20,000 over 2 years; MCA ₹1,10,000 over 2 years; BBA ₹90,000 over 3 years; B.Com ₹75,000 over 3 years; M.Com and MA ₹75,000 over 2 years). A ₹500 application fee applies; discounts for paying the full fee upfront. BCA is offered too, but its published fee was inconsistent, so ask a counsellor. Confirm the current fee with Online Manipal before applying.',
      'img' => 'images/uni-smu.jpg',
      'photoCredit' => [
        'Sikkim Manipal Institute of Technology gate, Majitar (part of Sikkim Manipal University). Photo: Krushna Sundar, CC BY 3.0',
        'https://commons.wikimedia.org/wiki/File:SIKKIM_MANIPAL_INSTITUTE_OF_TECHNOLOGY_-_panoramio.jpg'
      ],
      'courses' => [['MBA', 60000], ['MCA', 55000], ['BBA', 30000], ['B.Com', 25000], ['M.Com', 37500], ['MA', 37500]]
    ]
  ],
  'news' => [
    [
      'title' => 'Admission Session 2027-28: apply to Lovely Professional University (LPU) through Uni Edutech counsellors',
      'tag' => 'Admission 2027-28',
      'date' => '10 Oct 2026',
      'college' => 'lpu'
    ],
    [
      'title' => 'Admission Session 2027-28: Shoolini University applications with free counselling',
      'tag' => 'Admission 2027-28',
      'date' => '10 Oct 2026',
      'college' => 'shoolini'
    ],
    [
      'title' => 'Admission Session 2027-28: Bennett University programmes now on Uni Edutech',
      'tag' => 'Admission 2027-28',
      'date' => '10 Oct 2026',
      'college' => 'bennett'
    ],
    [
      'title' => 'Online MBA, BBA, BCA, MCA and B.Com from Manipal University Jaipur through Online Manipal',
      'tag' => 'Online Degrees',
      'date' => '18 Dec 2026',
      'college' => 'online-manipal'
    ],
    [
      'title' => 'Online MBA, MCA, BBA, B.Com, M.Com and MA from Sikkim Manipal University through Online Manipal',
      'tag' => 'Online Degrees',
      'date' => '18 Dec 2026',
      'college' => 'smu-online'
    ]
  ],
  'reviews' => []
];
