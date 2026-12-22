<?php
/* Site data for Uni Edutech: the admission partner universities (real institutions),
   with facts from their official websites. Exam dates are tentative.
   Edit this file to change universities, fees, packages, news or contact details.
   Each partner's computed fields (streams, lowest fee, "about" text, rank) are built in includes/bootstrap.php. */
defined('UE_APP') || exit;

return [
  'brand' => [
    'name' => 'Uni Edutech',
    'tagline' => 'Find the right university. We\'ll handle the rest.',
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
    ['id' => 'arts', 'name' => 'Arts & Humanities', 'icon' => '📚'],
    ['id' => 'doctoral', 'name' => 'Doctoral (Ph.D.)', 'icon' => '🎓']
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
    ['name' => 'LLB', 'full' => 'Bachelor of Laws', 'stream' => 'law', 'level' => 'PG', 'years' => 3, 'exams' => []],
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
    ['name' => 'MA', 'full' => 'Master of Arts', 'stream' => 'arts', 'level' => 'PG', 'years' => 2, 'exams' => []],
    ['name' => 'BBA LLB', 'full' => 'BBA LLB (Integrated)', 'stream' => 'law', 'level' => 'UG', 'years' => 5, 'exams' => ['CLAT']],
    ['name' => 'PG Diploma', 'full' => 'Post Graduate Diploma', 'stream' => 'computer', 'level' => 'Diploma', 'years' => 1, 'exams' => []],
    ['name' => 'Ph.D.', 'full' => 'Doctor of Philosophy', 'stream' => 'doctoral', 'level' => 'Doctorate', 'years' => 3, 'exams' => []],
    ['name' => 'B.Arch', 'full' => 'Bachelor of Architecture', 'stream' => 'design', 'level' => 'UG', 'years' => 5, 'exams' => []],
    ['name' => 'Pharm.D', 'full' => 'Doctor of Pharmacy', 'stream' => 'medical', 'level' => 'UG', 'years' => 6, 'exams' => []],
    ['name' => 'BPT', 'full' => 'Bachelor of Physiotherapy', 'stream' => 'medical', 'level' => 'UG', 'years' => 4.5, 'exams' => []],
    ['name' => 'Allied Health', 'full' => 'Allied Health Sciences (Optometry, Radiology, Lab Technology and more)', 'stream' => 'medical', 'level' => 'UG', 'years' => 4, 'exams' => []],
    ['name' => 'BHMCT', 'full' => 'Bachelor of Hotel Management and Catering Technology', 'stream' => 'management', 'level' => 'UG', 'years' => 4, 'exams' => []],
    ['name' => 'BFA', 'full' => 'Bachelor of Fine Arts / Performing Arts', 'stream' => 'arts', 'level' => 'UG', 'years' => 4, 'exams' => []],
    ['name' => 'B.Ed (Integrated)', 'full' => 'Integrated B.A. / B.Sc. B.Ed. (ITEP)', 'stream' => 'arts', 'level' => 'UG', 'years' => 4, 'exams' => []],
    ['name' => 'Diploma', 'full' => 'Diploma (after 12th)', 'stream' => 'arts', 'level' => 'Diploma', 'years' => 1, 'exams' => []],
    ['name' => 'M.Pharm', 'full' => 'Master of Pharmacy', 'stream' => 'medical', 'level' => 'PG', 'years' => 2, 'exams' => ['GATE']],
    ['name' => 'MPT', 'full' => 'Master of Physiotherapy', 'stream' => 'medical', 'level' => 'PG', 'years' => 2, 'exams' => []],
    ['name' => 'B.Ed', 'full' => 'Bachelor of Education', 'stream' => 'arts', 'level' => 'PG', 'years' => 2, 'exams' => []],
    ['name' => 'B.P.Ed', 'full' => 'Bachelor of Physical Education', 'stream' => 'arts', 'level' => 'PG', 'years' => 2, 'exams' => []],
    ['name' => 'B.Lib.I.Sc', 'full' => 'Bachelor of Library and Information Sciences', 'stream' => 'arts', 'level' => 'PG', 'years' => 1, 'exams' => []]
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
      'result' => 'Feb & Apr 2027',
      'guide' => [
        'official' => 'https://jeemain.nta.nic.in/',
        'papersUrl' => 'https://jeemain.nta.nic.in/',
        'eligibility' => [
          'Class 12 (or equivalent) passed in the previous two years, or appearing in the exam year.',
          'No age limit.',
          'For B.E./B.Tech: Physics and Mathematics are compulsory, with Chemistry, Biology, Biotechnology or a technical vocational subject.',
          'For NITs, IIITs and other centrally funded institutes you also need 75% in Class 12 (65% for SC/ST) or a place in the top 20 percentile of your board.',
          'Private universities such as LPU also accept JEE Main scores for B.Tech admission.'
        ],
        'syllabus' => [
          'Paper 1 (B.E./B.Tech): Physics, Chemistry and Mathematics from the Class 11 and 12 (NCERT) syllabus.',
          'Physics: mechanics, thermodynamics, electrostatics, magnetism, optics, modern physics and experimental skills.',
          'Chemistry: physical, organic and inorganic chemistry.',
          'Mathematics: algebra, calculus, coordinate geometry, vectors and 3D geometry, trigonometry, statistics and probability.',
          'Paper 2A (B.Arch) adds Aptitude and Drawing; Paper 2B (B.Planning) adds planning-based questions.',
          'The official chapter-wise syllabus is in the NTA information bulletin.'
        ],
        'pattern' => [
          'Paper 1: 75 questions, 300 marks, 3 hours, computer-based test.',
          '25 questions per subject: 20 multiple-choice and 5 numerical-value questions, all compulsory.',
          'Marking: +4 for a correct answer, −1 for a wrong answer, 0 if not attempted.',
          'Held in two sessions (January and April); your better score is used.',
          'Paper 2A (B.Arch): Mathematics 25, Aptitude 50 and Drawing 2 questions, 400 marks.'
        ],
        'prepare' => [
          'Finish the NCERT Class 11 and 12 books first — most questions build directly on them.',
          'Make a weekly plan that covers all three subjects, with one or two days for revision.',
          'Practise numerical-value questions daily; there are no options to guess from.',
          'Take full-length timed mock tests and analyse every mistake.',
          'Solve the previous years’ papers released by NTA, shift by shift.'
        ],
        'papers' => [
          'NTA publishes every shift’s question paper with its answer key on the official JEE Main website after the exam.',
          'Free mock tests are available on NTA’s National Test Abhyas app.'
        ]
      ]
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
      'result' => 'Jun 2027',
      'guide' => [
        'official' => 'https://jeeadv.ac.in/',
        'papersUrl' => 'https://jeeadv.ac.in/archive.html',
        'eligibility' => [
          'You must be among the top candidates in JEE Main Paper 1 (about 2.5 lakh across all categories).',
          'At most two attempts, in two consecutive years.',
          'An upper age limit applies (relaxed for SC, ST and PwD candidates) — check the official brochure.',
          'For IIT admission: 75% in Class 12 (65% for SC/ST/PwD) or a place in the top 20 percentile of your board.'
        ],
        'syllabus' => [
          'Physics, Chemistry and Mathematics at Class 11–12 level, asked at a deeper, more conceptual level than JEE Main.',
          'The official syllabus is published on the JEE Advanced website and differs slightly from JEE Main.'
        ],
        'pattern' => [
          'Two compulsory papers (Paper 1 and Paper 2), 3 hours each, computer-based, on the same day.',
          'Each paper has separate Physics, Chemistry and Mathematics sections.',
          'Question types and marking change every year: single-correct, multiple-correct (with partial marks), numerical and matching questions.',
          'Negative marking applies to some question types.',
          'Used for admission to the IITs.'
        ],
        'prepare' => [
          'Build strong concepts — JEE Advanced tests application, not memory.',
          'Practise multi-concept and multiple-correct questions, and learn the partial-marking rules.',
          'Solve the official past papers from the JEE Advanced archive in exam timing.',
          'Prepare together with JEE Main: the same base, with more depth.'
        ],
        'papers' => [
          'Official question papers and answer keys of past years are in the JEE Advanced archive.'
        ]
      ]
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
      'result' => 'Jun 2027',
      'guide' => [
        'official' => 'https://www.bitsadmission.com/',
        'papersUrl' => 'https://www.bitsadmission.com/',
        'eligibility' => [
          'Class 12 passed in the previous year, or appearing this year, with Physics, Chemistry and Mathematics (Biology for B.Pharm) and adequate English.',
          'At least 75% aggregate in Physics, Chemistry and Mathematics (PCB for B.Pharm), with at least 60% in each subject.',
          'First-rank holders of central and state boards get direct admission.'
        ],
        'syllabus' => [
          'Physics, Chemistry and Mathematics (or Biology) at NCERT Class 11–12 level.',
          'English Proficiency: grammar, vocabulary, reading comprehension.',
          'Logical Reasoning: verbal and non-verbal reasoning.'
        ],
        'pattern' => [
          'Computer-based, 3 hours, 130 questions.',
          'Physics 30, Chemistry 30, English 10, Logical Reasoning 20, Mathematics or Biology 40.',
          'Marking: +3 for a correct answer, −1 for a wrong answer.',
          '12 bonus questions if you answer all 130 within time (you cannot then change earlier answers).',
          'Held in two sessions; your better score is used.'
        ],
        'prepare' => [
          'Speed matters — about 1.4 minutes per question. Practise timed sectional tests.',
          'Do not skip English and Logical Reasoning; they are easy marks.',
          'Revise NCERT formulas and reactions daily.',
          'Take the official BITS practice test before the exam.'
        ],
        'papers' => [
          'BITS does not publish past papers. Registered candidates get an official practice test on the BITS admission website.'
        ]
      ]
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
      'result' => 'Jun 2027',
      'guide' => [
        'official' => 'https://cetcell.mahacet.org/',
        'papersUrl' => 'https://cetcell.mahacet.org/',
        'eligibility' => [
          'Class 12 with Physics and Mathematics, plus Chemistry, Biotechnology, Biology or a technical vocational subject.',
          'At least 45% in these subjects (40% for reserved categories of Maharashtra).',
          'Maharashtra domicile for state-quota seats; all-India candidates can apply for the remaining seats.'
        ],
        'syllabus' => [
          'PCM group: Physics, Chemistry and Mathematics; PCB group: Physics, Chemistry and Biology.',
          'Based on the Maharashtra State Board syllabus — about 20% from Class 11 and 80% from Class 12.'
        ],
        'pattern' => [
          'Computer-based, 3 hours in two papers.',
          'Paper 1: Mathematics, 50 questions of 2 marks each (90 minutes).',
          'Paper 2: Physics 50 + Chemistry 50 questions of 1 mark each (90 minutes).',
          'Total 200 marks. No negative marking.',
          'PCB group: Biology (100 questions, 1 mark each) instead of Mathematics.'
        ],
        'prepare' => [
          'Use the Maharashtra State Board textbooks, especially Class 12.',
          'There is no negative marking, so attempt every question.',
          'Work on Mathematics speed — it carries 100 of the 200 marks.',
          'Practise with the mock tests on the State CET Cell website.'
        ],
        'papers' => [
          'The State CET Cell publishes question papers and answer keys on its official website.'
        ]
      ]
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
      'result' => 'Mar 2027',
      'guide' => [
        'official' => 'https://gate2026.iitg.ac.in/',
        'papersUrl' => 'https://gate2026.iitg.ac.in/',
        'eligibility' => [
          'Bachelor’s degree holders, and students in the third or higher year of an undergraduate degree.',
          'Open to engineering, technology, architecture, science, commerce, arts and humanities students.',
          'No age limit. You can write one paper or two papers from the allowed combinations.'
        ],
        'syllabus' => [
          'About 30 subject papers, such as Computer Science (CS), Electronics (EC), Electrical (EE), Mechanical (ME), Civil (CE), Data Science & AI (DA) and Biotechnology (BT).',
          'Every paper has a common General Aptitude section plus the subject syllabus published on the GATE website.'
        ],
        'pattern' => [
          'Computer-based, 3 hours, 65 questions, 100 marks.',
          'General Aptitude: 10 questions (15 marks); subject: 55 questions (85 marks).',
          'Question types: multiple-choice (MCQ), multiple-select (MSQ) and numerical-answer (NAT).',
          'Negative marking only for MCQs: 1/3 mark for 1-mark questions, 2/3 mark for 2-mark questions.',
          'Used for M.Tech admission, PSU jobs and scholarships; the score is valid for 3 years.'
        ],
        'prepare' => [
          'Follow your paper’s official syllabus subject by subject, using standard textbooks.',
          'Practise with the on-screen virtual calculator used in the exam.',
          'Do not ignore General Aptitude — 15 easy marks.',
          'Solve at least the last 10 years’ papers for your subject.'
        ],
        'papers' => [
          'Previous years’ question papers and answer keys are on the official GATE website of the organising IIT (it changes every year).'
        ]
      ]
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
      'result' => 'Jun 2027',
      'guide' => [
        'official' => 'https://neet.nta.nic.in/',
        'papersUrl' => 'https://neet.nta.nic.in/',
        'eligibility' => [
          'Class 12 with Physics, Chemistry, Biology/Biotechnology and English.',
          'At least 50% in Physics, Chemistry and Biology together (40% for SC/ST/OBC, 45% for PwD).',
          'Minimum age 17 years by 31 December of the admission year. No upper age limit.',
          'Needed for MBBS, BDS and AYUSH courses, and for B.Sc Nursing at many institutes.'
        ],
        'syllabus' => [
          'Physics, Chemistry and Biology (Botany and Zoology) from the Class 11 and 12 (NCERT) syllabus.',
          'The official syllabus is published by the National Medical Commission.'
        ],
        'pattern' => [
          'Pen-and-paper (OMR), 3 hours, 180 questions, 720 marks.',
          'Physics 45, Chemistry 45 and Biology 90 questions, all compulsory.',
          'Marking: +4 for a correct answer, −1 for a wrong answer.'
        ],
        'prepare' => [
          'Read the NCERT Biology books line by line — Biology carries half the marks.',
          'Practise Physics numericals every day.',
          'Revise Chemistry reactions and NCERT examples.',
          'Take full mock tests on an OMR sheet in 3 hours.'
        ],
        'papers' => [
          'NTA publishes the question paper and answer key on the official NEET website after the exam.'
        ]
      ]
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
      'result' => 'Jan 2027',
      'guide' => [
        'official' => 'https://iimcat.ac.in/',
        'papersUrl' => 'https://iimcat.ac.in/',
        'eligibility' => [
          'Bachelor’s degree with at least 50% marks (45% for SC, ST and PwD) from a recognised university.',
          'Final-year students can also apply.'
        ],
        'syllabus' => [
          'Verbal Ability & Reading Comprehension (VARC): passages, para-jumbles, para summary, odd sentence out.',
          'Data Interpretation & Logical Reasoning (DILR): sets on tables, charts, arrangements and games.',
          'Quantitative Ability (QA): arithmetic, algebra, geometry, number system and modern maths.',
          'The IIMs do not publish an official syllabus.'
        ],
        'pattern' => [
          'Computer-based, 120 minutes: three sections of 40 minutes each, in a fixed order.',
          'About 68 questions in CAT 2025: VARC 24, DILR 22, QA 22.',
          'Multiple-choice: +3 for a correct answer, −1 for a wrong answer. Type-in-the-answer questions have no negative marking.',
          'Used by the IIMs and many other B-schools.'
        ],
        'prepare' => [
          'Read daily (editorials, long-form articles) to build reading speed.',
          'Solve DILR sets every day; choosing which sets to attempt is a key skill.',
          'Revise QA fundamentals and practise mixed-topic tests.',
          'Take full mocks with the 40-minute section timing and review each one.'
        ],
        'papers' => [
          'The IIMs do not publish full past papers. An official mock test is released on the CAT website before the exam.'
        ]
      ]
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
      'result' => 'Jan 2027',
      'guide' => [
        'official' => 'https://xatonline.in/',
        'papersUrl' => 'https://xatonline.in/',
        'eligibility' => [
          'Bachelor’s degree in any discipline, or in the final year of one.'
        ],
        'syllabus' => [
          'Verbal & Logical Ability, Decision Making, Quantitative Ability & Data Interpretation.',
          'General Knowledge (current affairs and static GK).'
        ],
        'pattern' => [
          'Computer-based. Part 1 (about 170 minutes): Verbal & Logical Ability, Decision Making, and Quantitative Ability & Data Interpretation.',
          'Part 2: General Knowledge, about 25 questions in a short separate slot.',
          'About 95 questions in total.',
          'Marking: +1 for a correct answer, −0.25 for a wrong answer; no negative marking in General Knowledge.',
          'A small penalty applies for leaving many questions unanswered.',
          'Used by XLRI and many other B-schools.'
        ],
        'prepare' => [
          'Decision Making is unique to XAT — practise business and ethical case questions.',
          'Read regularly for the verbal section, which is often tough.',
          'Keep up with current affairs for the GK section.',
          'Take the official mock test and full-length mocks.'
        ],
        'papers' => [
          'An official mock test is available on the XAT website.'
        ]
      ]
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
      'result' => 'Within 2 weeks',
      'guide' => [
        'official' => 'https://mat.aima.in/',
        'papersUrl' => 'https://mat.aima.in/',
        'eligibility' => [
          'Bachelor’s degree in any discipline; final-year students can apply.'
        ],
        'syllabus' => [
          'Language Comprehension, Intelligence & Critical Reasoning, Mathematical Skills, Data Analysis & Sufficiency, and Economic & Business Environment.'
        ],
        'pattern' => [
          '150 questions (30 in each of 5 sections), 120 minutes.',
          'Marking: +1 for a correct answer, −0.25 for a wrong answer.',
          'Held several times a year, as a paper-based, computer-based or internet-based (from home) test.',
          'The Economic & Business Environment section is not counted in the composite score.'
        ],
        'prepare' => [
          'Practise speed — about 48 seconds per question.',
          'Focus on the four scored sections first.',
          'Take timed mock tests and keep the negative marking in mind.'
        ],
        'papers' => [
          'Sample papers and mock tests are on the official MAT (AIMA) website.'
        ]
      ]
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
      'result' => 'Jul 2027',
      'guide' => [
        'official' => 'https://cuet.nta.nic.in/',
        'papersUrl' => 'https://cuet.nta.nic.in/',
        'eligibility' => [
          'Class 12 passed or appearing. No age limit.',
          'Each university sets its own programme eligibility (subjects and marks).'
        ],
        'syllabus' => [
          'Languages: reading comprehension, vocabulary and grammar.',
          'Domain subjects (e.g., Physics, Accountancy, History): based on the NCERT Class 12 syllabus.',
          'General Test: general knowledge, current affairs, mental ability, numerical ability and logical reasoning.'
        ],
        'pattern' => [
          'Computer-based. Choose up to 5 subjects (languages, domain subjects and the General Test).',
          '50 questions per test, all compulsory, 60 minutes per test.',
          'Marking: +5 for a correct answer, −1 for a wrong answer.'
        ],
        'prepare' => [
          'Choose your subjects according to the programmes and universities you want.',
          'Study the NCERT Class 12 books for your domain subjects.',
          'Practise with NTA’s mock tests to get used to the computer-based format.'
        ],
        'papers' => [
          'Mock tests and earlier papers are available from NTA on the official CUET website.'
        ]
      ]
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
      'result' => 'Dec 2026',
      'guide' => [
        'official' => 'https://consortiumofnlus.ac.in/',
        'papersUrl' => 'https://consortiumofnlus.ac.in/',
        'eligibility' => [
          'CLAT UG: Class 12 with at least 45% (40% for SC/ST); students appearing in Class 12 can apply. No upper age limit.',
          'CLAT PG (LL.M.): LL.B. with at least 50% (45% for SC/ST).'
        ],
        'syllabus' => [
          'English Language, Current Affairs including General Knowledge, Legal Reasoning, Logical Reasoning and Quantitative Techniques.',
          'All sections are passage-based.'
        ],
        'pattern' => [
          'CLAT UG: 120 questions, 120 marks, 2 hours, pen-and-paper.',
          'Marking: +1 for a correct answer, −0.25 for a wrong answer.',
          'Used for admission to the National Law Universities and many private law schools.'
        ],
        'prepare' => [
          'Read a national newspaper every day for current affairs and reading speed.',
          'Practise passage-based legal reasoning — apply the given principle, not outside knowledge.',
          'Solve the Consortium’s previous papers in 2 hours.'
        ],
        'papers' => [
          'The Consortium of NLUs publishes previous question papers on its official website.'
        ]
      ]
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
      'result' => 'Mar 2027',
      'guide' => [
        'official' => 'https://admissions.nid.edu/',
        'papersUrl' => 'https://admissions.nid.edu/',
        'eligibility' => [
          'B.Des: Class 12 passed or appearing, in any stream. An age limit applies (relaxed for reserved categories).',
          'M.Des: a bachelor’s degree.'
        ],
        'syllabus' => [
          'There is no fixed syllabus. The test checks drawing and sketching, visualisation, observation, creativity, colour sense and design awareness, plus general knowledge.'
        ],
        'pattern' => [
          'Two stages: DAT Prelims, a written test of design aptitude with objective and subjective questions.',
          'DAT Mains for shortlisted candidates: studio test and interview or portfolio review.'
        ],
        'prepare' => [
          'Sketch every day — people, objects and spaces from observation.',
          'Practise creative and visual-thinking exercises against the clock.',
          'Follow design, art and current affairs news.'
        ],
        'papers' => [
          'Check NID’s admissions portal for sample questions and the latest admission brochure.'
        ]
      ]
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
      'feeSource' => 'https://www.lpu.in/programmes/regular/12th',
      'exams' => ['LPUNEST'],
      'feeNote' => 'All 154 regular programmes open after 12th (lpu.in/programmes/regular/12th) and all 98 programmes open after graduation (lpu.in/programmes/all/graduation), as listed in December 2026. LPU publishes fees per semester; first-year fee shown = 2 semesters, before LPUNEST and other scholarships. Exam fee (₹5,000 per semester) and hostel are extra. LPU currently shows its Admission 2026 fees and says the 2027 fees will be updated soon.',
      'img' => 'images/hero-lpu.jpg',
      'photoCredit' => ['LPU campus, Phagwara. Photo: Dhiraj Chouhan / Unsplash', 'https://unsplash.com/'],
      'courses' => [
        ['B.Tech', 320000, 'B.Tech. (Computer Science and Engineering)', 4],
        ['B.Tech', 280000, 'B.Tech. (Electronics and Communication Engineering)', 4],
        ['B.Tech', 280000, 'B.Tech. (Electrical Engineering)', 4],
        ['B.Tech', 280000, 'B.Tech. (Civil Engineering)', 4],
        ['B.Tech', 280000, 'B.Tech. (ME - Mechatronics)', 4],
        ['B.Tech', 280000, 'B.Tech. (Automobile Engineering)', 4],
        ['B.Tech', 280000, 'B.Tech. (Chemical Engineering)', 4],
        ['B.Tech', 280000, 'B.Tech. (Aerospace Engineering)', 4],
        ['B.Tech', 280000, 'B.Tech. (Biomedical Engineering)', 4],
        ['B.Tech', 280000, 'B.Tech. (Food Technology)', 4],
        ['B.Tech', 280000, 'B.Tech. (Mechanical Engineering)', 4],
        ['B.Tech', 280000, 'B.Tech. (Electrical and Electronics Engineering)', 4],
        ['B.Tech', 280000, 'B.Tech. (Biotechnology)', 4],
        ['B.Tech', 900000, 'B.Tech. (CSE - AI and System Design) with Global Tech Immersion', 4],
        ['B.Tech', 400000, 'B.Tech. (Hons.) (CSE - AI and Cyber Security) in tie-up with CompTIA', 4],
        ['B.Tech', 400000, 'B.Tech. (Hons.) (CSE- Data Science and Data Engineering) in tie-up with TransOrg Analytics', 4],
        ['B.Tech', 360000, 'B.Tech (CSE - AI and Data Analytics) in tie-up with Quantiphi', 4],
        ['B.Tech', 400000, 'B.Tech. (CSE - AI and Software Product Engineering) in tie-up with Kalvium', 4],
        ['B.Tech', 400000, 'B.Tech. (CSE - AI and Data Engineering) in tie-up with Futurense', 4],
        ['B.Tech', 360000, 'B.Tech. (ECE - Semiconductor and VLSI Design) in tie-up with Tru-Chip and FutureWiz', 4],
        ['B.Tech', 400000, 'B.Tech. (CSE - Generative Artificial Intelligence) [Gen AI] in tie-up with Microsoft', 4],
        ['B.Tech', 400000, 'B.Tech. (CSE - Artificial Intelligence and Fintech) in tie-up with Paytm', 4],
        ['B.Tech', 400000, 'B.Tech. (CSE - Artificial Intelligence and DevOps) in tie-up with Xebia', 4],
        ['B.Tech', 280000, 'B.Tech. (Civil Engineering - AI and ML)', 4],
        ['B.Tech', 280000, 'B.Tech. (EE - Artificial Intelligence)', 4],
        ['B.Tech', 320000, 'B.Tech. (ECE - Semiconductor and Chip Design)', 4],
        ['B.Tech', 360000, 'B.Tech. (ECE - Artificial Intelligence and Automation)', 4],
        ['B.Tech', 320000, 'B.Tech. (CSE - Computer Science and Business Systems)', 4],
        ['B.Tech', 400000, 'B.Tech. (Genetics and Artificial Intelligence)', 4],
        ['B.Tech', 400000, 'B.Tech. (CSE - Artificial Intelligence and Data Science)', 4],
        ['B.Tech', 400000, 'B.Tech. (CSE - Artificial Intelligence and Robotics)', 4],
        ['B.Tech', 400000, 'B.Tech. (CSE - Artificial Intelligence and Machine Learning)', 4],
        ['B.Tech', 400000, 'B.Tech. (CSE - Artificial Intelligence and Cloud Computing)', 4],
        ['B.Tech', 280000, 'B.Tech. (ME - Artificial Intelligence and Machine Learning)', 4],
        ['B.Tech', 360000, 'B.Tech. (Robotics and Automation)', 4],
        ['B.Tech', 360000, 'B.Tech. (CSE - Data Science with ML)', 4],
        ['B.Tech', 280000, 'B.Tech. (Automobile Engineering) [2+2 with international credit transfer option]', 4],
        ['B.Tech', 280000, 'B.Tech. (Mechanical Engineering) [2+2 with International Credit Transfer Option]', 4],
        ['B.Tech', 280000, 'B.Tech. (ME - Mechatronics) [2+2 with International Credit Transfer Option]', 4],
        ['B.Tech', 280000, 'B.Tech. (Civil Engineering) [2+2 with International Credit Transfer Option]', 4],
        ['B.Tech', 280000, 'B Tech (Biotechnology) [2+2 with international credit transfer option]', 4],
        ['B.Tech', 320000, 'B Tech (CSE) [2+2 with international credit transfer option]', 4],
        ['B.Tech', 280000, 'B Tech (ECE) [2+2 with international credit transfer option]', 4],
        ['B.Tech', 180000, 'Integrated B.Tech - M.Tech (Urban and Regional Planning)', 5],
        ['BCA', 180000, 'BCA (Hons.)/ (Hons. with Research)', 3],
        ['BCA', 180000, 'BCA (Bachelor of Computer Applications)', 3],
        ['BCA', 240000, 'BCA (Artificial Intelligence and Machine Learning) in tie-up with IBM', 3],
        ['BCA', 240000, 'BCA (Data Science) in tie-up with IBM', 3],
        ['BCA', 240000, 'BCA (Cyber Security) in tie-up with CompTIA', 3],
        ['BCA', 240000, 'BCA (Artificial Intelligence and Data Analytics)', 3],
        ['BCA', 240000, 'BCA (AI and Robotics)', 3],
        ['BCA', 240000, 'BCA (AI and Cloud Computing)', 3],
        ['BBA', 180000, 'BBA (Bachelor of Business Administration)', 3],
        ['BBA', 700000, 'BBA (Hons.) (Technology and Management) with Global Immersion', 4],
        ['BBA', 240000, 'BBA (Fintech and Artificial Intelligence) in tie-up with Paytm', 3],
        ['BBA', 240000, 'BBA (International Accounting) Integrated With UK-ACCA', 3],
        ['BBA', 240000, 'BBA (Corporate Finance) Integrated with US CPA', 3],
        ['BBA', 240000, 'BBA (Financial Markets) in tie-up with NSE Academy', 3],
        ['BBA', 240000, 'BBA (Business Analytics) in tie-up with Institute of Analytics', 3],
        ['BBA', 240000, 'BBA (International Finance) Integrated With US-CMA', 3],
        ['BBA', 240000, 'BBA (Artificial Intelligence and Machine Learning)', 3],
        ['BBA', 180000, 'BBA (Tourism, Hospitality and Event Management)', 3],
        ['BBA', 240000, 'BBA (Digital Marketing and Artificial Intelligence)', 3],
        ['BBA', 180000, 'BBA (Cargo, Logistics and Supply Chain Management)', 3],
        ['BBA', 180000, 'BBA (Airlines and Airport Management)', 3],
        ['BBA', 180000, 'BBA [2+2 with International Credit Transfer Option]', 3],
        ['BBA', 180000, 'BBA (Hons.)/ (Hons. with Research)', 4],
        ['BBA', 240000, 'Integrated BBA - MBA', 5],
        ['B.Com', 180000, 'B.Com. (Bachelor of Commerce)', 3],
        ['B.Com', 220000, 'B.Com. (International Accounting) with UK-ACCA', 3],
        ['B.Com', 220000, 'B.Com. (Corporate Finance) Integrated with US CPA', 3],
        ['B.Com', 220000, 'B.Com. (Fintech and Artificial Intelligence) in tie-up with Paytm', 3],
        ['B.Com', 220000, 'B.Com. (Management Accounting and International Finance) Integrated with US-CMA', 3],
        ['B.Com', 180000, 'B.Com. [2+2 with International Credit Transfer Option]', 3],
        ['B.Com', 180000, 'B.Com. (Hons.)/ (Hons. with Research)', 4],
        ['B.Des', 280000, 'B.Design (UI/UX)', 4],
        ['B.Des', 280000, 'B.Design (Animation and VFX)', 4],
        ['B.Des', 280000, 'B.Design (Interior and Furniture)', 4],
        ['B.Des', 280000, 'B.Design (Product and Industrial)', 4],
        ['B.Des', 280000, 'B.Design (Fashion)', 4],
        ['B.Des', 180000, 'B.Design (Film and TV Production)', 4],
        ['B.Des', 280000, 'B.Design (Graphics)', 4],
        ['B.Des', 280000, 'B.Design (Gaming)', 4],
        ['B.Des', 280000, 'B Design (Fashion) [2+2 with international credit transfer option]', 4],
        ['B.Arch', 240000, 'B.Architecture (Bachelor of Architecture)', 5],
        ['B.Sc', 180000, 'B.Sc. (Biotechnology)', 3],
        ['B.Sc', 180000, 'B.Sc. (Microbiology)', 3],
        ['B.Sc', 180000, 'B.Sc. (Economics)', 3],
        ['B.Sc', 180000, 'B.Sc. (Hotel and Hospitality Management)', 3],
        ['B.Sc', 280000, 'B.Sc. (Fashion Design)', 3],
        ['B.Sc', 280000, 'B.Sc. (Gaming Design)', 3],
        ['B.Sc', 280000, 'B.Sc. (Graphics Design)', 4],
        ['B.Sc', 280000, 'B.Sc. (Interior and Furniture Design)', 3],
        ['B.Sc', 280000, 'B.Sc. (Animation and VFX Design)', 3],
        ['B.Sc', 120000, 'B.Sc. (Health and Physical Education)', 3],
        ['B.Sc', 180000, 'B.Sc. (Film and TV Production)', 3],
        ['B.Sc', 180000, 'B.Sc. (Forensic Sciences)', 3],
        ['B.Sc', 180000, 'B.Sc. (Food Technology)', 3],
        ['B.Sc', 120000, 'B.Sc. (Zoology)', 3],
        ['B.Sc', 120000, 'B.Sc. (Chemistry)', 3],
        ['B.Sc', 120000, 'B.Sc. (Physics)', 3],
        ['B.Sc', 120000, 'B.Sc. (Mathematics)', 3],
        ['B.Sc', 180000, 'B.Sc. (Information Technology)', 3],
        ['B.Sc', 240000, 'B.Sc. (Computer Science - Cyber Security) in tie-up with CompTIA', 3],
        ['B.Sc', 120000, 'B.Sc. (Public Policy) in tie-up with CRISP (Centre for Research in Schemes and Policies)', 3],
        ['B.Sc', 240000, 'B.Sc. (Culinary Arts)', 3],
        ['B.Sc', 240000, 'B.Sc. (Clinical Embryology)', 4],
        ['B.Sc', 180000, 'B.Sc. (Airlines, Tourism and Hospitality)', 3],
        ['B.Sc', 180000, 'B.Sc. (IT) [2+2 with International Credit Transfer Option]', 3],
        ['B.Sc', 180000, 'B.Sc. (Hons.)/ (Hons with Research) Economics', 4],
        ['B.Sc', 180000, 'B.Sc. (Hons.)/ (Hons with Research) Forensic Sciences', 4],
        ['B.Sc', 180000, 'B.Sc. (Hons.)/ (Hons with Research) Biotechnology', 4],
        ['B.Sc', 180000, 'B.Sc. (Hons.)/ (Hons with Research) Microbiology', 4],
        ['B.Sc', 180000, 'B.Sc. (Hons.)/ (Hons with Research) Food Technology', 4],
        ['B.Sc', 120000, 'B.Sc. (Hons.)/ (Hons with Research) Zoology', 4],
        ['B.Sc', 120000, 'B.Sc. (Hons.)/ (Hons with Research) Physics', 4],
        ['B.Sc', 120000, 'B.Sc. (Hons.)/ (Hons with Research) Chemistry', 4],
        ['B.Sc', 120000, 'B.Sc. (Hons.)/ (Hons with Research) Mathematics', 4],
        ['B.Sc', 240000, 'B.Sc. (Hons.) Agriculture', 4],
        ['BA', 120000, 'Bachelor of Arts (B.A.)', 3],
        ['BA', 120000, 'B.A. (Social Sciences)', 3],
        ['BA', 120000, 'Bachelor of Social Work (BSW)', 3],
        ['BA', 180000, 'B.A. (Journalism and Mass Communication)', 3],
        ['BA', 120000, 'B.A. (Fine Arts)', 3],
        ['BA', 120000, 'B.A. (Music Vocal)', 3],
        ['BA', 120000, 'B.A. (Theatre)', 3],
        ['BA', 120000, 'Bachelor of Physical Education and Sports (BPES)', 3],
        ['BA', 180000, 'Bachelor of Psychology (B.Psy)', 4],
        ['BA', 400000, 'Bachelor in Clinical Psychology (B.Clin. Psy) with Rehabilitation Council Of India (RCI Approved)', 4],
        ['BA', 120000, 'B.A. (Hons.)/ (Hons. with Research)', 4],
        ['BA', 120000, 'Bachelor of Social Work (Hons.)/ (Hons with Research)', 4],
        ['BFA', 120000, 'BPA (Music Vocal)', 4],
        ['BFA', 120000, 'BPA (Theatre)', 4],
        ['BFA', 120000, 'Bachelor of Fine Arts (BFA)', 4],
        ['BA LLB', 320000, 'B.A., LL.B.(Hons.)', 5],
        ['BBA LLB', 320000, 'BBA, LL.B. (Hons.)', 5],
        ['B.Pharm', 320000, 'B.Pharm. (Bachelor of Pharmacy)', 4],
        ['Pharm.D', 320000, 'Pharm.D (Doctor of Pharmacy) in tie-up with Capitol Hospital, Jalandhar', 6],
        ['Pharm.D', 320000, 'Pharm.D (PB) in tie-up with Capitol Hospital, Jalandhar', 3],
        ['BPT', 240000, 'Bachelor of Physiotherapy (B.PT)', 5],
        ['Allied Health', 120000, 'Diploma in Medical Laboratory Technology (DMLT)', 2],
        ['Allied Health', 200000, 'Bachelor of Medical Laboratory Science', 3],
        ['Allied Health', 240000, 'Bachelor of Occupational Therapy (B.OT)', 5],
        ['Allied Health', 200000, 'Bachelor of Optometry', 5],
        ['Allied Health', 200000, 'Bachelor of Medical Radiology and Imaging Technology', 4],
        ['Allied Health', 200000, 'Bachelor of Cardiovascular Technology', 4],
        ['Allied Health', 200000, 'Bachelor of Anaesthesia and Operation Theatre Technology', 4],
        ['Allied Health', 200000, 'Bachelor of Radiation Therapy Technology (B.RTT)', 4],
        ['Allied Health', 180000, 'Bachelor of Nutrition and Dietetics (Honours)', 4],
        ['BHMCT', 180000, 'Bachelor of Hotel Mgt and Catering Technology (BHMCT)', 4],
        ['BHMCT', 180000, 'Bachelor of Hotel Mgt and Catering Technology (BHMCT) [2+2 with international credit transfer option]', 4],
        ['B.Ed (Integrated)', 80000, 'B.A. B.Ed. (Secondary Stage) - Four Year Integrated Teacher Education Programme (ITEP)', 4],
        ['B.Ed (Integrated)', 80000, 'B.A. B.Ed. Spl. Ed. (Multiple Disability – Preparatory Stage) - ISITEP', 4],
        ['B.Ed (Integrated)', 80000, 'B.Sc. B.Ed. (Secondary Stage) - Four Year Integrated Teacher Education Programme (ITEP)', 4],
        ['Diploma', 20000, 'Diploma Library and information Sciences (D. Lib.I.Sc.)', 1],
        ['M.Tech', 180000, 'M.Tech. (Aerospace Engineering)', 2],
        ['M.Tech', 180000, 'M.Tech. (Biotechnology)', 2],
        ['M.Tech', 200000, 'M.Tech. (Computer Science and Engineering)', 2],
        ['M.Tech', 180000, 'M.Tech. (Food Technology)', 2],
        ['M.Tech', 180000, 'M.Tech. (Structural Engineering)', 2],
        ['M.Tech', 180000, 'M.Tech. (Construction Management)', 2],
        ['M.Tech', 180000, 'M.Tech (Robotics and Artificial Intelligence)', 2],
        ['M.Tech', 200000, 'M.Tech. (Data Science and Analytics)', 2],
        ['M.Tech', 180000, 'M.Tech. (VLSI Design)', 2],
        ['M.Tech', 200000, 'M.Tech. (Information Security and Cyber Forensics)', 2],
        ['M.Tech', 200000, 'M.Tech. (Machine Learning and Artificial intelligence)', 2],
        ['M.Tech', 200000, 'M.Tech. (Computer Science and Engineering) (by Research) [1+1 with international credit transfer option]', 2],
        ['M.Tech', 180000, 'M.Tech. (Biotechnology) [1+1 with International Credit Transfer Option]', 2],
        ['MBA', 440000, 'MBA (Master of Business Administration)', 2],
        ['MBA', 540000, 'MBA (Business Analytics) in knowledge partnership with EY', 2],
        ['MBA', 540000, 'MBA (Financial Markets) in tie-up with NSE Academy', 2],
        ['MBA', 540000, 'MBA (Supply Chain and Logistics) in tie-up with CII Institute of Logistics', 2],
        ['MBA', 540000, 'MBA (Data Science and Artificial intelligence)', 2],
        ['MBA', 440000, 'MBA (Digital and Social Media Marketing)', 2],
        ['MBA', 540000, 'MBA (Fintech and Artificial Intelligence)', 2],
        ['MBA', 280000, 'MBA (Tourism, Aviation and Hospitality)', 2],
        ['MBA', 440000, 'MBA (Hospital and Healthcare Management)', 2],
        ['MBA', 440000, 'MBA (International Business)', 2],
        ['MBA', 440000, 'MBA [1+1 with International Credit Transfer Option]', 2],
        ['MCA', 280000, 'MCA (Artificial Intelligence and Data Analytics)', 2],
        ['MCA', 200000, 'MCA (Master of Computer Applications)', 2],
        ['MCA', 280000, 'MCA (Hons.) (Artificial Intelligence and Machine Learning) in tie-up with IBM', 2],
        ['MCA', 280000, 'MCA (Hons.) (Data Science) in tie-up with GUVI (HCL)', 2],
        ['MCA', 280000, 'MCA (Hons.) (Cyber Security) in tie-up with CompTIA and Quickheal', 2],
        ['M.Com', 120000, 'M.Com. (Master of Commerce)', 2],
        ['M.Des', 180000, 'M.Design (Interior and Furniture)', 2],
        ['M.Sc', 180000, 'M.Sc. (UI/UX Design)', 2],
        ['M.Sc', 180000, 'M.Sc. (Fashion Design)', 2],
        ['M.Sc', 180000, 'M.Sc. (Interior and Furniture Design)', 2],
        ['M.Sc', 180000, 'M.Sc. (Animation and VFX Design)', 2],
        ['M.Sc', 180000, 'Masters of Nutrition and Dietetics', 2],
        ['M.Sc', 240000, 'M.Sc. (Agriculture) Agronomy', 2],
        ['M.Sc', 120000, 'M.Sc. (Economics)', 2],
        ['M.Sc', 180000, 'M.Sc. (Forensic Sciences)', 2],
        ['M.Sc', 180000, 'M.Sc. (Food Science and Technology)', 2],
        ['M.Sc', 120000, 'M.Sc. (Geography)', 2],
        ['M.Sc', 120000, 'M.Sc. (Mathematics)', 2],
        ['M.Sc', 180000, 'M.Sc. (Film and TV Production)', 2],
        ['M.Sc', 120000, 'M.Sc. (Statistics and Data Analytics)', 2],
        ['M.Sc', 240000, 'M.Sc. (Agriculture) Genetics and Plant Breeding', 2],
        ['M.Sc', 240000, 'M.Sc. (Agriculture) Soil Science', 2],
        ['M.Sc', 240000, 'M.Sc. (Agriculture) Entomology', 2],
        ['M.Sc', 240000, 'M.Sc. (Agriculture) Plant Pathology', 2],
        ['M.Sc', 240000, 'M.Sc. (Horticulture) Fruit Science', 2],
        ['M.Sc', 240000, 'M.Sc. (Horticulture) Vegetable Science', 2],
        ['M.Sc', 180000, 'M.Sc. (Information Technology)', 2],
        ['M.Sc', 240000, 'M.Sc. (Horticulture) Floriculture and Landscaping', 2],
        ['M.Sc', 280000, 'M.Sc. (Data Science) in tie-up with IBM', 2],
        ['M.Sc', 120000, 'M.Sc. (Public Policy) in tie-up with CRISP (Centre for Research in Schemes and Policies)', 2],
        ['M.Sc', 400000, 'M.Sc. (Clinical Embryology) in tie-up with CooperSurgical', 2],
        ['M.Sc', 180000, 'M.Sc. (Forensic Psychology)', 2],
        ['M.Sc', 180000, 'M.Sc. (Digital Forensics and Cyber Security)', 2],
        ['M.Sc', 200000, 'Master of Medical Laboratory Science in Medical Microbiology', 2],
        ['M.Sc', 120000, 'M.Sc. (Hons.) Zoology', 2],
        ['M.Sc', 180000, 'M.Sc. (Hons.) Microbiology', 2],
        ['M.Sc', 120000, 'M.Sc. (Hons.) Chemistry', 2],
        ['M.Sc', 120000, 'M.Sc. (Hons.) Physics', 2],
        ['M.Sc', 180000, 'M.Sc. (Hons.) Biotechnology', 2],
        ['MA', 120000, 'M.A. (Economics)', 2],
        ['MA', 120000, 'M.A. (Mathematics)', 2],
        ['MA', 120000, 'M.A. (History)', 2],
        ['MA', 120000, 'M.A. (Sociology)', 2],
        ['MA', 120000, 'M.A. (Political Science)', 2],
        ['MA', 120000, 'M.A. (Psychology)', 2],
        ['MA', 80000, 'M.A. (Education)', 2],
        ['MA', 120000, 'Master of Social Work (MSW)', 2],
        ['MA', 120000, 'M.A. (English)', 2],
        ['MA', 20000, 'M.A. (Punjabi)', 2],
        ['MA', 120000, 'M.P.Ed. (Master of Physical Education)', 2],
        ['MA', 20000, 'M.A. (Hindi)', 2],
        ['MA', 20000, 'Master of Library and Information Sciences (M. Lib. I. Sc.)', 1],
        ['MA', 120000, 'Master of Fine Arts (MFA)', 2],
        ['MA', 180000, 'M.A. (Journalism and Mass Communication)', 2],
        ['MA', 120000, 'Master of Performing Arts (MPA)', 2],
        ['MA', 180000, 'M.A. (Counselling Psychology)', 2],
        ['MA', 180000, 'M.A. (Applied Psychology)', 2],
        ['MA', 400000, 'Master in Clinical Psychology (M.Clin. Psy) with Rehabilitation Council Of India (RCI Approved)', 2],
        ['LLB', 180000, 'LL.B.', 3],
        ['LLM', 180000, 'LL.M.', 1],
        ['M.Pharm', 320000, 'M.Pharm. (Pharmaceutics)', 2],
        ['M.Pharm', 320000, 'M.Pharm. (Pharmaceutical Analysis)', 2],
        ['M.Pharm', 320000, 'M.Pharm. (Pharmacology)', 2],
        ['M.Pharm', 320000, 'M.Pharm. (Pharmaceutical Chemistry)', 2],
        ['M.Pharm', 320000, 'M.Pharm. (Pharmacy Practice) in tie-up with CMC Ludhiana', 2],
        ['MPT', 200000, 'M.PT (Musculoskeletal Sciences)', 2],
        ['MPT', 200000, 'M.PT (Neuro Sciences)', 2],
        ['MPT', 200000, 'M.PT (Sports Sciences)', 2],
        ['B.Ed', 80000, 'B.Ed. (Bachelor of Education)', 2],
        ['B.P.Ed', 120000, 'B.P.Ed. (Bachelor of Physical Education)', 2],
        ['B.Lib.I.Sc', 20000, 'Bachelor of Library and Information Sciences (B. Lib. I.Sc.)', 1],
        ['Ph.D.', 100000, 'Ph.D. (Computer Science and Engineering) [Full Time Mode]', 2],
        ['Ph.D.', 100000, 'Ph.D. (Computer Science and Engineering) [Part Time Mode]', 3]
      ]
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
      'feeNote' => 'Fees shown are for students from outside Himachal Pradesh (HP and J&K domicile fees are lower): 2 semesters of the official 2027-28 fee (non-HP), before scholarships. For “with Specialisations” programmes the lowest specialisation fee is shown. A refundable ₹10,000 academic security deposit is charged once. Programmes without a fee are not yet in Shoolini’s fee table; ask our counsellor.',
      'img' => 'images/uni-shoolini.jpg',
      'photoCredit' => [
        'Shoolini University campus, Solan. Photo: Dreamz abhi, CC BY-SA 4.0',
        'https://commons.wikimedia.org/wiki/File:Sholini_university_campus_2.jpg'
      ],
      'courses' => [
        ['B.Tech', 251000, 'B Tech Biomedical Engineering', 4],
        ['B.Tech', 402000, 'B Tech Biotechnology (with AI)', 4],
        ['B.Sc', 210000, 'BSc (Hons) Forensic Science', null],
        ['B.Tech', 301000, 'B Tech Biotechnology', 4],
        ['B.Sc', 199000, 'BSc (Hons) Biotechnology', null],
        ['B.Tech', 402000, 'B Tech (Summit Research Program)', 4],
        ['BA', 154000, 'BA (Hons) English', null],
        ['BA', 154000, 'BA (Hons) History', null],
        ['BA', 154000, 'BA (Hons) Political Science', null],
        ['BA', 154000, 'BA (Hons) Economics', null],
        ['BA', 154000, 'BA (Hons) Sociology', null],
        ['BA', 129000, 'BA Journalism and Mass Communication', null],
        ['B.Pharm', 212000, 'B Pharmacy', 4],
        ['B.Com', 166000, 'BCom (Hons)', null],
        ['B.Com', 172000, 'BCom (Hons) Also with ACCA', null],
        ['BBA', 129000, 'BBA (General) Also with ACCA', null],
        ['BBA', 209000, 'BBA (Specialisations) Also with ACCA', null],
        ['B.Sc', 154000, 'BSc (Hons) Nutrition and Dietetics', null],
        ['B.Sc', 175000, 'BSc (Hons) Agriculture', 4],
        ['B.Tech', 227000, 'B Tech Civil Engineering with Specialisations', 4],
        ['B.Tech', 314000, 'B Tech Artificial Intelligence with Specialisations', 4],
        ['B.Tech', 278000, 'B Tech CSE with Specialisations', 4],
        ['BCA', 169000, 'BCA with Specialisations', null],
        ['B.Sc', 196000, 'BSc (Hons) Microbiology', null],
        ['B.Tech', 251000, 'B Tech Bioinformatics', 4],
        ['BA LLB', 172000, 'BA LLB', 5],
        ['LLB', 160000, 'LLB', 3],
        ['BBA LLB', 183000, 'BBA LLB', 5],
        ['B.Sc', 104000, 'BSc (Hons) Yoga', null],
        ['B.Sc', 182000, 'BSc Hospitality and Hotel Administration', null],
        ['B.Tech', 294000, 'B Tech Food Technology', 4],
        ['B.Sc', 194000, 'BSc (Hons) Food Technology', null],
        ['BA', 154000, 'BA/ BSc (Hons) Psychology with Specialisations', null],
        ['B.Des', 263000, 'B Design', 4],
        ['B.Sc', 135000, 'BSc (Hons)', 4],
        ['M.Tech', 221000, 'M Tech Bioinformatics', 2],
        ['M.Sc', 210000, 'MSc Forensic Science', 2],
        ['M.Sc', 202000, 'MSc Biotechnology', 2],
        ['M.Sc', 277000, 'MSc Biotechnology (1 Year)', 1],
        ['M.Sc', 190000, 'MSc Microbiology', 2],
        ['M.Sc', 244000, 'MSc Microbiology (1 Year)', 1],
        ['M.Tech', 221000, 'M Tech Biotechnology', 2],
        ['M.Tech', 215000, 'M Tech Civil', 2],
        ['MA', 129000, 'MA (English Literature)', 2],
        ['MA', 129000, 'MA Journalism & Mass Communication', 2],
        ['LLM', 147000, 'LLM', 1],
        ['MCA', 196000, 'MCA with Specialisations', 2],
        ['M.Tech', 215000, 'M Tech CSE', 2],
        ['M.Sc', 160000, 'MSc Data Science', 2],
        ['MBA', 477000, 'MBA with Specialisations', 2],
        ['M.Sc', 184000, 'MSc Nutrition and Dietetics', 2],
        ['M.Sc', 123000, 'MSc Yoga', 2],
        ['M.Sc', null, 'MSc Yoga Therapy', 2],
        ['M.Sc', 178000, 'MSc Agriculture (Agronomy)', 2],
        ['M.Sc', 178000, 'MSc Agriculture Genetics & Plant Breeding', 2],
        ['M.Sc', null, 'MSc Agriculture (Entomology)', 2],
        ['M.Sc', 184000, 'MSc Botany', 2],
        ['M.Sc', 184000, 'MSc Zoology', 2],
        ['MA', 129000, 'MA Mathematics', 2],
        ['M.Sc', 184000, 'MSc Physics', 2],
        ['M.Sc', 184000, 'MSc Chemistry', 2],
        ['M.Sc', 196000, 'MSc Food Technology', 2],
        ['M.Sc', 277000, 'MSc Food Technology (1 Year)', 1],
        ['M.Tech', 221000, 'M Tech Food Technology', 2],
        ['MA', 196000, 'MA/ MSc Psychology with Specialisations', 2],
        ['M.Pharm', 254000, 'M Pharmacy Pharmaceutical Chemistry', 2],
        ['M.Pharm', 254000, 'M Pharmacy Pharmaceutics', 2],
        ['M.Pharm', 254000, 'M Pharmacy Pharmacology', 2],
        ['Ph.D.', 186000, 'PhD Biotechnology', null],
        ['Ph.D.', 159000, 'PhD Economics', null],
        ['Ph.D.', 186000, 'PhD Env Science', null],
        ['Ph.D.', 170000, 'PhD Legal Sciences', null],
        ['Ph.D.', 186000, 'PhD Microbiology', null],
        ['Ph.D.', 159000, 'PhD Mathematics', null],
        ['Ph.D.', 178000, 'PhD Pharma', null],
        ['Ph.D.', 159000, 'PhD Disaster Management', null],
        ['Ph.D.', 159000, 'PhD English', null],
        ['Ph.D.', 148500, 'PhD Genetics', null],
        ['Ph.D.', 170000, 'PhD Journalism', null],
        ['Ph.D.', 170000, 'PhD Mechanical', null],
        ['Ph.D.', 159000, 'PhD Psychology', null],
        ['Ph.D.', 186000, 'PhD Physics', null],
        ['Ph.D.', 159000, 'PhD Water Management', null],
        ['Ph.D.', 186000, 'PhD Botany', null],
        ['Ph.D.', 148500, 'PhD ECE', null],
        ['Ph.D.', 186000, 'PhD Food Technology', null],
        ['Ph.D.', 148500, 'PhD History', null],
        ['Ph.D.', 170000, 'PhD Management', null],
        ['Ph.D.', 159000, 'PhD Political Science', null],
        ['Ph.D.', 186000, 'PhD Zoology', null],
        ['Ph.D.', 159000, 'PhD Yoga', null],
        ['Ph.D.', 148500, 'PhD Data Sciences', null],
        ['Ph.D.', 170000, 'PhD Civil', null],
        ['Ph.D.', 159000, 'PhD Energy', null],
        ['Ph.D.', 159000, 'PhD Human Resource', null],
        ['Ph.D.', 170000, 'PhD Mass Communication', null],
        ['Ph.D.', 170000, 'PhD CSE', null],
        ['Ph.D.', 186000, 'PhD Chemistry', null],
        ['Ph.D.', 186000, 'PhD Biology', null],
        ['B.Sc', null, 'BSc (Hons) Dual Degree with The University of Melbourne', null],
        ['M.Sc', null, 'MSc (Biotechnology) Dual Degree with Royal Holloway University, London', null],
        ['M.Sc', null, 'MSc (Psychology) Dual Degree with Royal Holloway University, London', null],
        ['B.Tech', null, 'B Tech/ B Eng (Civil Engineering) Dual Degree Program with the University of Edinburgh', null],
        ['MBA', null, 'MBA (Master of Business Administration) – Online', 2],
        ['B.Com', null, 'BCom (Honours) – Online', null],
        ['MBA', null, 'MBA Premium – Online', 2],
        ['MA', null, 'MA (English Literature) – Online', 2],
        ['BCA', null, 'Bachelor of Computer Applications – Online', null],
        ['M.Sc', null, 'MSc in Data Science – Online', 2],
        ['BBA', null, 'BBA (Bachelor of Business Administration) – Online', null],
        ['MCA', null, 'MCA (Master of Computer Applications) – Online', 2],
        ['MA', null, 'MA in Journalism & Mass Communication – Online', 2]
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
      'feeNote' => 'Year-1 tuition from the official 2026-27 fee structure where shown; for other programmes ask our counsellor for the latest fee. A one-time registration fee (₹45,000 for most programmes), hostel (from ₹1,70,000 a year) and other charges are extra. Fees are subject to revision as per university policy.',
      'img' => 'images/uni-bennett.jpg',
      'photoCredit' => [
        'Bennett University campus, Greater Noida (aerial). Photo: Rohitsoniverma, CC BY-SA 4.0',
        'https://commons.wikimedia.org/wiki/File:BU_DRONE_IMAGE_-2.jpg'
      ],
      'courses' => [
        ['B.Tech', 380000, 'B. Tech (Computer Science Engineering)', 4],
        ['BBA', 308000, 'BBA', 3],
        ['BCA', 180000, 'BCA', 3],
        ['BA LLB', 360000, 'Integ. B.A. LL.B. (Hons.)', 5],
        ['B.Des', 550000, 'B. Des (Hons.)', 4],
        ['B.Sc', 175000, 'B.Sc. (Artificial Intelligence)', 3],
        ['BA', 325000, 'B.A. (Mass Communication)', 3],
        ['LLM', 150000, 'LL.M.', 1],
        ['B.Tech', null, 'B.Tech (Artificial Intelligence)', 4],
        ['BCA', null, 'BCA (Artificial Intelligence)', null],
        ['B.Tech', null, 'B.Tech (Electronics & Communication Engineering)', 4],
        ['B.Tech', null, 'B.Tech (Electronics & Computer Engineering)', 4],
        ['B.Tech', null, 'B.Tech (Mechanical Engineering)', 4],
        ['B.Tech', null, 'B.Tech (Engineering Physics)', 4],
        ['B.Tech', null, 'B.Tech (Biotech)', 4],
        ['B.Tech', null, 'B.Tech + M.Tech (Biotech) (Dual Degree)', null],
        ['B.Tech', null, 'B.Tech + M.Tech (Computer Science & Engineering) (Dual Degree)', null],
        ['BCA', null, 'BCA + MCA (Dual Degree)', null],
        ['BA', null, 'B.A. (Hons.) Liberal Arts', null],
        ['BA', null, 'B.A. (Hons.) Psychology', null],
        ['BA', null, 'B.A. (Hons.) Economics', null],
        ['BA', null, 'B.A. (Hons.) English Literature', null],
        ['BA', null, 'B.A. (Hons.) Sociology', null],
        ['BA', null, 'B.A. (Hons.) Philosophy', null],
        ['BA', null, 'B.A. (Hons.) Business Studies', null],
        ['BA', null, 'B.A. (Hons.) Political Science & International Relations', null],
        ['BBA LLB', null, 'Integ. BBA LL.B. (Hons.)', 5],
        ['BA', null, 'B.A. (Film, TV & Web Series)', null],
        ['B.Des', null, 'B. Des (Hons.) Fashion Design', null],
        ['B.Des', null, 'B. Des (Hons.) Intelligent Textile Design', null],
        ['B.Des', null, 'B. Des (Hons) Product Design with AI', null],
        ['B.Des', null, 'B. Des (Hons.) Game Design', null],
        ['B.Des', null, 'B. Des (Hons.) Advanced Animation & VFX in partnership with CII', null],
        ['B.Des', null, 'B. Des (Hons.) Communication Design', null],
        ['BBA', null, 'BBA + MBA (Dual Degree)', null],
        ['B.Com', null, 'B.Com (Finance & Accounting)', null],
        ['B.Com', null, 'B.Com (International Accounting & Finance) Integrated with ACCA', null],
        ['M.Tech', null, 'M.Tech (Artificial Intelligence)', 2],
        ['M.Sc', null, 'M. Sc. (Artificial Intelligence)', 2],
        ['MCA', null, 'MCA (Artificial Intelligence)', 2],
        ['PG Diploma', null, 'PG Diploma AI in Healthcare in collaboration with MAX Healthcare', null],
        ['M.Des', null, 'M.Des (Communication Design)', 2],
        ['MCA', null, 'MCA', 2],
        ['M.Tech', null, 'M.Tech (Computer Science Engineering)', 2],
        ['M.Tech', null, 'M. Tech (Biotech)', 2],
        ['M.Tech', null, 'M. Tech (Material Science & Engineering)', 2],
        ['M.Tech', null, 'M. Tech Electronics and Communication Engineering (VLSI Design and Technology)', 2],
        ['M.Tech', null, 'M.Tech (Computer Science & Engineering) + Ph.D. (Dual Degree)', null],
        ['MBA', null, 'MBA', 2],
        ['MBA', null, 'MBA (Marketing)', 2],
        ['MBA', null, 'MBA (Business Analytics)', 2],
        ['MBA', null, 'MBA (Finance)', 2],
        ['MBA', null, 'MBA (Human Resource)', 2],
        ['MBA', null, 'MBA (Media)', 2],
        ['MBA', null, 'MBA (Logistics & Supply Chain)', 2],
        ['MBA', null, 'MBA (Production & Operations)', 2],
        ['MBA', null, 'MBA (Healthcare)', 2],
        ['MBA', null, 'MBA (Sports)', 2],
        ['MBA', null, 'MBA (Entrepreneurship & Family Business)', 2],
        ['MA', null, 'Master\'s in Economics', null],
        ['Ph.D.', null, 'Ph.D. (Doctor of Philosophy)', null],
        ['B.Des', null, 'B. Des (Fashion Design) Global (2+2) – Kent State University, USA', 4],
        ['B.Tech', null, 'B. Tech (CSE) Global (2+2) – Iowa State University, USA', 4],
        ['B.Tech', null, 'B. Tech (CSE) Global (2+2 or 3+1) – University of Essex, UK', 4],
        ['BA', null, 'B.A. (Liberal Arts) Global (2+1) – University of Essex, UK', 3],
        ['BBA', null, 'BBA Global (2+1) – University of Essex, UK', 3],
        ['BA', null, 'B.A. (Film, TV & Web Series/Mass Comm.) Global (2+1) – University of Essex, UK', 3],
        ['B.Tech', null, 'B. Tech (CSE) Global (2+1+1) - University of Birmingham, UK', 4],
        ['BBA', null, 'BBA Global (1+1+1) - University of Reading, UK', 3],
        ['B.Tech', null, 'B. Tech (Electronics Engineering) VLSI Design and Technology Powered by L&T EduTech', 4],
        ['B.Tech', null, 'B. Tech (Mechanical Engineering) Smart Manufacturing Powered by L&T EduTech', 4],
        ['B.Tech', null, 'B. Tech (Computer Science Engineering) AI Techniques and ML Algorithms Powered by L&T EduTech', 4],
        ['B.Tech', null, 'B. Tech CSE Cyber Security Co-created & Co-delivered by KPMG in partnership with Macquarie University, Australia', 4],
        ['BBA', null, 'BBA (Gen AI) Co-created & Co-delivered by KPMG', null],
        ['BBA', null, 'BBA (Data Analytics) Co-created & Co-delivered by KPMG', null],
        ['MBA', null, 'MBA (Data Science & Business Analytics) Co-created & Co-delivered by KPMG', 2],
        ['MBA', null, 'MBA (Strategy, Management & Consulting) Co-created & Co-delivered by KPMG', 2],
        ['MA', null, 'M.A. in Public Policy Co-created & Co-delivered by KPMG', null]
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
