<?php

namespace Database\Seeders;

use App\Models\AiKnowledgeBase;
use App\Models\CvEntry;
use App\Models\CvProfile;
use Illuminate\Database\Seeder;

class CvSeeder extends Seeder
{
    public function run(): void
    {
        // 1. CV Profile (from salisconsulting.com & official CV)
        CvProfile::updateOrCreate(
            ['id' => 1],
            [
                'full_name' => 'Salistiao Alfaya Cardoso',
                'headline' => 'IT Consultant • AI & Software Engineer • Network & Cybersecurity Specialist',
                'location' => 'Becora, Dili, Timor-Leste',
                'phone' => '+670 7874 3386',
                'email' => 'csnetworkingspecialist@gmail.com',
                'website' => 'https://salisdev.com',
                'years_experience' => '20+ Years',
                'countries_experience' => 'Timor-Leste, Australia, Japan, Indonesia, Fiji & Vanuatu',
                'summary' => 'Results-driven IT Consultant, Full-Stack Software & Mobile Engineer (Android & iOS), AI Automation Architect, and Enterprise Network & Security Specialist with 20+ years of hands-on experience delivering mission-critical government, UN/INGO, enterprise, and academic platforms across Timor-Leste, Australia, Japan, Indonesia, Fiji, and Vanuatu.',
                'languages' => [
                    ['name' => 'Tetum', 'level' => '99% (Native / Fluent)'],
                    ['name' => 'Bahasa Indonesia', 'level' => '95% (Fluent)'],
                    ['name' => 'English', 'level' => '90% (Professional)'],
                    ['name' => 'Português', 'level' => '89% (Professional)'],
                ],
            ]
        );

        // 2. Curated Work Experience, Education, Certifications & Publications
        $entries = [
            // Work Experience
            ['section_type' => 'experience', 'sort_order' => 1, 'title' => 'IT Consultant', 'organization' => 'Ministry of Commerce and Industry Timor-Leste (MCI)', 'period' => '2025 – Present', 'location' => 'Dili, Timor-Leste', 'description' => 'Architected and developed the national Consumers Complaint Management System.'],
            ['section_type' => 'experience', 'sort_order' => 2, 'title' => 'Web Developer', 'organization' => 'MCA-TL', 'period' => '2024 – Present', 'location' => 'Dili, Timor-Leste', 'description' => 'Design, develop, and maintain modern, high-performance, responsive, scalable institutional websites and web applications.'],
            ['section_type' => 'experience', 'sort_order' => 3, 'title' => 'IT Consultant', 'organization' => 'MDRHC-GATD (Ministério do Desenvolvimento Rural e Habitação Comunitária)', 'period' => '2023 – Present', 'location' => 'Dili, Timor-Leste', 'description' => 'Design and implement tailored digital transformation solutions, institutional web portals, technical advisory, and staff capacity training.'],
            ['section_type' => 'experience', 'sort_order' => 4, 'title' => 'IT Consultant', 'organization' => 'UN-IOM (International Organization for Migration)', 'period' => '2022 – Present', 'location' => 'Timor-Leste', 'description' => 'Developed Migration Information and Data Analysis System (MIDAS); deployed live servers and NAS infrastructure across 5 Border Control Posts (BCPs) and Dili Immigration Office; delivered cybersecurity & data-exchange training for Police and Immigration officers; built IOM ERP and Asset Management systems.'],
            ['section_type' => 'experience', 'sort_order' => 5, 'title' => 'IT Consultant', 'organization' => 'MSSI (Ministry of Social Solidarity and Inclusion)', 'period' => '2022 – 2023', 'location' => 'Dili, Timor-Leste', 'description' => 'Engineered a multi-platform Web and Android system and established dedicated data center infrastructure.'],
            ['section_type' => 'experience', 'sort_order' => 6, 'title' => 'IT Consultant', 'organization' => 'PLAN International & UNICEF', 'period' => '2020 – 2021', 'location' => 'Dili, Timor-Leste', 'description' => 'Designed and built accessible Web & Android platforms for the Spotlight Project, Project Management System (PLAN International), and an online/offline Hotline Management System (UNICEF).'],
            ['section_type' => 'experience', 'sort_order' => 7, 'title' => 'IT Consultant / Web Developer', 'organization' => 'PRADET Timor-Leste', 'period' => '2018 – Present', 'location' => 'Dili, Timor-Leste', 'description' => 'Developed comprehensive Information Management Systems including cloud servers, Spotlight Data Management, HRD, Leave, Complaint, Archive, Vehicle, Asset, Event, Visitor, and Warehouse Management Systems.'],
            ['section_type' => 'experience', 'sort_order' => 8, 'title' => 'IT Consultant', 'organization' => 'Tobishima Corporation (Japan)', 'period' => '2018 – 2019', 'location' => 'Timor-Leste', 'description' => 'Engineered a web-based Monitoring and Supervision Management System for large-scale infrastructure project operations.'],
            ['section_type' => 'experience', 'sort_order' => 9, 'title' => 'IT Consultant', 'organization' => 'CCI-TL (Chamber of Commerce and Industry Timor-Leste)', 'period' => '2015 – 2018', 'location' => 'Dili, Timor-Leste', 'description' => 'Built multilingual Web Application, Business Repository, and Human Resource Management System with full IT advisory, deployment, and user training.'],
            ['section_type' => 'experience', 'sort_order' => 10, 'title' => 'Lecturer & Researcher', 'organization' => 'UNITAL, IOB & IPDC', 'period' => '2015 – Present', 'location' => 'Dili, Timor-Leste', 'description' => 'University teaching, curriculum development, laboratory instruction, academic research, and ICT mentoring.'],
            ['section_type' => 'experience', 'sort_order' => 11, 'title' => 'Director of ICT', 'organization' => 'Universidade Oriental Timor Lorosa\'e (UNITAL)', 'period' => '2015 – 2017', 'location' => 'Dili, Timor-Leste', 'description' => 'Directed university ICT strategy and engineered integrated HRD, Logistics, Academic, and Payroll Management Systems.'],
            ['section_type' => 'experience', 'sort_order' => 12, 'title' => 'Cisco Networking Administrator', 'organization' => 'Formulatrix', 'period' => '2013', 'location' => 'Salatiga, Indonesia', 'description' => 'Managed enterprise Cisco routing/switching, firmware upgrades, hosted IP voice services, remote troubleshooting, and data center IP capacity audits.'],
            ['section_type' => 'experience', 'sort_order' => 13, 'title' => 'Backend Developer', 'organization' => 'Universidade Nacional Timor Lorosa\'e (UNTL)', 'period' => '2012 – 2014', 'location' => 'Dili, Timor-Leste', 'description' => 'Developed the university Education Management System and core academic modules.'],
            ['section_type' => 'experience', 'sort_order' => 14, 'title' => 'Network Administrator', 'organization' => 'Satya Wacana Christian University (SWCU)', 'period' => '2008 – 2011', 'location' => 'Salatiga, Indonesia', 'description' => 'Designed and administered campus network architecture, firewall & security policies, routing/switching, hosted IP voice, and data center monitoring.'],

            // Education & Bootcamps
            ['section_type' => 'education', 'sort_order' => 1, 'title' => 'Computer Science', 'organization' => 'Binus University', 'period' => '2017 – Present', 'location' => 'Jakarta, Indonesia', 'description' => 'Advanced studies in Computer Science and Software Engineering.'],
            ['section_type' => 'education', 'sort_order' => 2, 'title' => 'Full Stack Developer Coding Boot Camp', 'organization' => 'Columbia Engineering', 'period' => '2019', 'location' => 'Remote / International', 'description' => 'Intensive full-stack modern web architecture and cloud engineering bootcamp.'],
            ['section_type' => 'education', 'sort_order' => 3, 'title' => 'Software Engineering Program', 'organization' => 'Institute of Data Singapore', 'period' => '2017 – 2018', 'location' => 'Singapore', 'description' => 'Applied software engineering, data systems, and enterprise architecture.'],
            ['section_type' => 'education', 'sort_order' => 4, 'title' => 'Bachelor of Information Communication Technology (ICT)', 'organization' => 'Satya Wacana Christian University (SWCU)', 'period' => '2008 – 2013', 'location' => 'Central Java, Indonesia', 'description' => 'Undergraduate degree in Computer Science / ICT with specialization in Networking & Quality of Service.'],
            ['section_type' => 'education', 'sort_order' => 5, 'title' => 'Computer Sciences', 'organization' => 'Instituto Profissional de Canossa (IPDC)', 'period' => '2006 – 2008', 'location' => 'Dili, Timor-Leste', 'description' => 'Foundational studies in computer science, systems administration, and software development.'],

            // Certifications & Credentials
            ['section_type' => 'certification', 'sort_order' => 1, 'title' => 'Cisco Certified Network Professional (CCNP)', 'organization' => 'Cisco', 'period' => 'Certified', 'location' => 'Global', 'description' => 'Enterprise routing, switching, and advanced network infrastructure design.'],
            ['section_type' => 'certification', 'sort_order' => 2, 'title' => 'Cisco CyberOps Associate', 'organization' => 'Cisco Networking Academy', 'period' => '2013', 'location' => 'Global', 'description' => 'Security operations, threat monitoring, intrusion analysis, and incident response.'],
            ['section_type' => 'certification', 'sort_order' => 3, 'title' => 'Cisco Certified Network Associate (CCNA)', 'organization' => 'Cisco', 'period' => 'Certified', 'location' => 'Global', 'description' => 'Enterprise IP connectivity, VLANs, network security fundamentals, and automation.'],
            ['section_type' => 'certification', 'sort_order' => 4, 'title' => 'MikroTik & Linux Systems Certification', 'organization' => 'MikroTik / Linux', 'period' => 'Certified', 'location' => 'Indonesia / Timor-Leste', 'description' => 'RouterOS enterprise routing, firewalling, bandwidth management (HTB/QoS), and Linux server administration.'],
            ['section_type' => 'certification', 'sort_order' => 5, 'title' => 'Oracle & Microsoft Technical Certificates', 'organization' => 'Oracle / Microsoft', 'period' => 'Certified', 'location' => 'Global', 'description' => 'Relational database management, enterprise application tooling, and platform administration.'],

            // Publications
            ['section_type' => 'publication', 'sort_order' => 1, 'title' => 'Quality of Service, HTB, Bandwidth Management at Edifício Palácio Presidente da República Democrática de Timor-Leste', 'organization' => 'UKSW Academic Repository (uksw.edu)', 'period' => '2014', 'location' => 'Indonesia / Timor-Leste', 'description' => 'Published network engineering research on Hierarchical Token Bucket (HTB) QoS and bandwidth management for presidential palace infrastructure.'],
        ];

        foreach ($entries as $entry) {
            CvEntry::updateOrCreate(
                [
                    'section_type' => $entry['section_type'],
                    'title' => $entry['title'],
                    'organization' => $entry['organization'],
                ],
                array_merge($entry, ['is_active' => true])
            );
        }

        // 3. Sync verified CV credentials into Gemini AI Knowledge Base (idempotent)
        AiKnowledgeBase::updateOrCreate(
            ['topic' => 'Verified Career Experience, Education & Certifications'],
            [
                'content' => 'Salistiao Alfaya Cardoso has 20+ years of experience across Timor-Leste, Australia, Japan, Indonesia, Fiji, and Vanuatu. Key institutional engagements include: IT Consultant for Ministry of Commerce and Industry (MCI, 2025–Present), Web Developer for MCA-TL (2024–Present), IT Consultant for MDRHC-GATD (2023–Present), IT Consultant for UN-IOM (2022–Present — MIDAS migration system, 5 Border Control Posts servers/NAS, Police & Immigration cybersecurity training, ERP/Asset apps), MSSI (2022–2023), PLAN International & UNICEF (Spotlight Project & Hotline System), PRADET (2018–Present), Tobishima Corporation Japan (2018–2019), CCI-TL, Director ICT at UNITAL, Lecturer at UNITAL/IOB/IPDC, Cisco Network Administrator at Formulatrix Indonesia, and Network Administrator at SWCU. Education: Binus University, Columbia Engineering Coding Boot Camp (Full Stack), Institute of Data Singapore, SWCU Bachelor of ICT, IPDC. Certifications: Cisco CCNP, Cisco CyberOps Associate, Cisco CCNA, MikroTik, Linux, Oracle, and Microsoft. Languages: Tetum (99%), Indonesian (95%), English (90%), Portuguese (89%).',
                'is_active' => true,
            ]
        );
    }
}
