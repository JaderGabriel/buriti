<?php

return [
    /*
    | Identidade visual do produto. RuntimeVersions / product_*() / <x-product.release>
    | lêem daqui — mudar versão ou codinome actualiza rodapé, sidebar, títulos e roadmap.
    |
    | Porto é onde a corrente desemboca: destinos, contatos e avisos
    | encontram o compositor sem sair do painel.
    */
    'name' => 'BURI-TI',
    'version' => '1.10',
    'codename' => 'Porto',
    'tagline' => 'Tecnologia para Pessoas',

    'seo' => [
        'description' => 'Consultoria em TI, sistemas Laravel, Moodle, i-Educar e painéis de indicadores. A BURI-TI acompanha da proposta à operação, com escopo claro.',
        'locale' => 'pt_BR',
        'area_served' => 'Brasil',
        'alternate_names' => [
            'BURI-TI Tecnologia',
            'BURI-TI Tecnologia para Negócios',
        ],
        'pages' => [
            'privacy' => 'Política de privacidade da BURI-TI: tratamento de dados no site, CRM, Telegram e Google, em conformidade com a LGPD.',
            'cookies' => 'Política de cookies da BURI-TI: cookies necessários, preferências de interface e ausência de analytics de publicidade.',
        ],
    ],

    'varsenne' => [
        'verify_url' => 'https://varsenne.com.br/verify/buriti-be8fbd',
        'badge_url' => 'https://api.varsenne.com.br/api/badges/4aa3b21f-f16c-4753-aa97-4fdd5ba88745',
    ],

    'contact' => [
        'email' => null,
        'phone' => null,
        'whatsapp' => null,
        'linkedin_url' => null,
        'github_url' => null,
        'telegram_url' => null,
        'telegram_handle' => null,
    ],

    'google_calendar_url' => 'https://calendar.google.com/calendar/u/0/r',

    'meetings' => [
        'meet' => 'https://meet.google.com/new',
        'teams' => 'https://teams.microsoft.com/l/meeting/new',
        'jitsi_host' => 'https://meet.jit.si',
    ],

    'services' => [
        [
            'icon' => 'consulting',
            'title' => 'Consultoria em TI',
            'description' => 'Diagnóstico de necessidades e um plano tecnológico alinhado ao seu negócio.',
        ],
        [
            'icon' => 'code',
            'title' => 'Desenvolvimento de Software',
            'description' => 'Sistemas web e integrações Laravel alinhados ao processo real da operação.',
        ],
        [
            'icon' => 'bi',
            'title' => 'Business Intelligence',
            'description' => 'Painéis e números para a gestão decidir — Power BI e bases educacionais.',
        ],
        [
            'icon' => 'project',
            'title' => 'Gestão de Projetos',
            'description' => 'Entrega em ciclos curtos, com prioridade clara, transparência e prazos realistas.',
        ],
        [
            'icon' => 'support',
            'title' => 'Suporte e Integrações',
            'description' => 'Suporte contínuo, integrações entre sistemas (i-Educar, biometria, catracas) e operação estável.',
        ],
        [
            'icon' => 'train',
            'title' => 'Moodle e educação corporativa',
            'description' => 'Implementação e operação de AVA Moodle, jornadas de aprendizagem em escala e capacitação de equipes.',
        ],
    ],

    'team' => [
        'intro' => 'A BURI-TI é liderada por quem entrega: engenharia, dados e gestão de projeto no mesmo diálogo com o cliente.',
        'people' => [
            [
                'name' => 'Jader Gabriel',
                'role' => 'Fundador · Analista de Sistemas e Projetos',
                'initials' => 'JG',
                'featured' => true,
                'photo' => 'images/team/jader-gabriel.jpg',
                'bio' => 'CEO da BURI-TI: une diagnóstico de negócio, engenharia (PHP/Laravel) e plataformas de aprendizagem — Moodle, WordPress, BI e operação educacional — para transformar requisito em entrega mensurável.',
                'focus' => [
                    'Consultoria e governança de TI',
                    'Laravel, Moodle, WordPress e i-Educar',
                    'Power BI e indicadores gerenciais',
                    'Educação corporativa e capacitação',
                ],
                'links' => [
                    'linkedin' => 'https://www.linkedin.com/in/jadergabriel/',
                    'github' => 'https://github.com/JaderGabriel',
                    'telegram' => 'https://t.me/JaderGabriel',
                    'site' => 'https://buriti.dev.br',
                ],
                'career' => [
                    'headline' => 'Trajetória que o contratante precisa ver',
                    'summary' => 'Analista e desenvolvedor full-stack com atuação em educação corporativa, governança de TI e plataformas digitais. Experiência em escala (AVAs Moodle, integrações WordPress e sistemas educacionais) e entrega técnica prática em PHP/Laravel, indicadores e operações.',
                    'attractors' => [
                        'Domínio prático de Moodle (AVA), WordPress e integrações entre e-commerce, dados e aprendizagem.',
                        'Experiência com educação corporativa em escala — jornadas com dezenas de milhares de colaboradores e reporting para gestão.',
                        'Stack madura: PHP/Laravel senior, Rails, i-Educar, Power BI, SQL, Linux/AWS e DevOps.',
                        'Perfil híbrido: fala a linguagem do negócio e entrega código, painéis e operação estável.',
                        'Cases em segurança do trabalho, idiomas, gestão municipal e plataformas sob NDA (ex.: Odin).',
                    ],
                    /*
                    | Como produz o resultado — síntese de entrevista técnica,
                    | escrita para o cliente entender processo, qualidade e postura.
                    */
                    'practice' => [
                        'title' => 'Como o resultado é produzido',
                        'intro' => 'Além das ferramentas: o modo de trabalhar — alinhamento, versionamento, testes, monitoramento e responsabilidade sobre o código.',
                        'pillars' => [
                            [
                                'title' => 'Experiência técnica',
                                'body' => 'Domínio em PHP, Ruby on Rails, C# e Golang, com foco em educação corporativa e na integração entre Moodle e Laravel.',
                            ],
                            [
                                'title' => 'Processo de desenvolvimento',
                                'body' => 'Prioriza leitura detalhada do card, alinhamento com o Tech Lead, branches com nomes claros e testes locais rigorosos antes de avançar.',
                            ],
                            [
                                'title' => 'Uso de IA',
                                'body' => 'Usa IA para acelerar código base, com padronização e controle do desenvolvedor — a qualidade fica sob responsabilidade humana.',
                            ],
                            [
                                'title' => 'Versionamento e dependências',
                                'body' => 'Aplica git rebase para manter histórico limpo e reduzir conflitos; no Laravel, gerencia dependências com Composer.',
                            ],
                            [
                                'title' => 'Testes e monitoramento',
                                'body' => 'Escreve testes unitários e de interface; em produção, usa Datadog para acompanhar erros e corrigir com rapidez.',
                            ],
                            [
                                'title' => 'Postura profissional',
                                'body' => 'Valoriza feedback técnico fundamentado, responsabilidade individual e entendimento profundo do código entregue.',
                            ],
                        ],
                    ],
                    'timeline' => [
                        [
                            'period' => 'Atual',
                            'title' => 'CEO · BURI-TI Tecnologia',
                            'detail' => 'Governança de TI, plataformas corporativas, consultoria, BI e desenvolvimento sob medida.',
                        ],
                        [
                            'period' => 'Educação pública',
                            'title' => 'Assistente educacional · Prefeitura de Pirapora',
                            'detail' => 'Apoio à implantação de sistemas educacionais e ambientes virtuais de aprendizagem.',
                        ],
                        [
                            'period' => 'Educação corporativa',
                            'title' => 'Gestão de AVA Moodle e plataformas web',
                            'detail' => 'Operação de Moodle, WordPress, integrações com e-commerce e bases de gestão — inclusive jornadas corporativas de grande porte.',
                        ],
                        [
                            'period' => 'Consultoria',
                            'title' => 'Consultor Moodle · PISAC e clientes',
                            'detail' => 'Moodle focado em educação corporativa e segurança do trabalho; suporte e capacitação de uso.',
                        ],
                        [
                            'period' => 'Engenharia',
                            'title' => 'Full-stack · Laravel, Rails, i-Educar e BI',
                            'detail' => 'ERPs e pacotes educacionais, Power BI, integrações (biometria, Educacenso) e repositórios sob contrato.',
                        ],
                    ],
                    'stack_spotlight' => [
                        'Moodle', 'WordPress', 'PHP', 'Laravel', 'Ruby on Rails', 'C#', 'Golang', 'i-Educar',
                        'Power BI', 'MySQL', 'PostgreSQL', 'AWS', 'JavaScript', 'Datadog', 'DevOps',
                    ],
                ],
                /*
                | Logos + tipo de experiência:
                | direct = hands-on / entrega; related = ecossistema adjacente;
                | indirect = via integração ou cliente; operational = ops/hospedagem.
                | icon  = slug Simple Icons (jsDelivr)
                | logo  = asset local em public/ (prioridade sobre icon; cores oficiais)
                | invert = aplicar dark:invert no SVG monocromático (default: true se icon, false se logo)
                */
                'technologies' => [
                    'title' => 'Tecnologias, sistemas e operação',
                    'intro' => 'Tecnologias usadas na entrega — com o tipo de experiência em cada item.',
                    'levels' => [
                        'direct' => [
                            'label' => 'Experiência direta',
                            'hint' => 'domínio hands-on em projetos e entrega',
                        ],
                        'related' => [
                            'label' => 'Relacionada',
                            'hint' => 'uso frequente no ecossistema e projetos adjacentes',
                        ],
                        'indirect' => [
                            'label' => 'Indireta',
                            'hint' => 'contato via integração, suporte ou ambiente do cliente',
                        ],
                        'operational' => [
                            'label' => 'Operacional',
                            'hint' => 'administração, hospedagem e operação de servidores',
                        ],
                    ],
                    'items' => [
                        // Direta — linguagens, frameworks, LMS/CMS, dados
                        ['name' => 'PHP', 'icon' => 'php', 'level' => 'direct', 'kind' => 'linguagem'],
                        ['name' => 'Laravel', 'icon' => 'laravel', 'level' => 'direct', 'kind' => 'framework'],
                        ['name' => 'Blade', 'icon' => null, 'level' => 'direct', 'kind' => 'template'],
                        ['name' => 'JavaScript', 'icon' => 'javascript', 'level' => 'direct', 'kind' => 'linguagem'],
                        ['name' => 'SQL', 'icon' => null, 'level' => 'direct', 'kind' => 'dados'],
                        ['name' => 'MySQL', 'icon' => 'mysql', 'level' => 'direct', 'kind' => 'banco'],
                        ['name' => 'PostgreSQL', 'icon' => 'postgresql', 'level' => 'direct', 'kind' => 'banco'],
                        ['name' => 'Moodle', 'icon' => 'moodle', 'level' => 'direct', 'kind' => 'lms'],
                        ['name' => 'WordPress', 'icon' => 'wordpress', 'level' => 'direct', 'kind' => 'cms'],
                        // Logo oficial ieducar.org (ícone; horizontal em images/tech/ieducar-hor.webp)
                        ['name' => 'i-Educar', 'logo' => 'images/tech/ieducar-icon.png', 'level' => 'direct', 'kind' => 'sistema'],
                        ['name' => 'Power BI', 'logo' => 'images/tech/power-bi.svg', 'level' => 'direct', 'kind' => 'bi'],
                        ['name' => 'Git', 'icon' => 'git', 'level' => 'direct', 'kind' => 'ferramenta'],
                        ['name' => 'Linux', 'icon' => 'linux', 'level' => 'direct', 'kind' => 'sistema'],
                        ['name' => 'REST APIs', 'icon' => 'openapiinitiative', 'level' => 'direct', 'kind' => 'integração'],

                        // Relacionada
                        ['name' => 'Ruby on Rails', 'icon' => 'rubyonrails', 'level' => 'related', 'kind' => 'framework'],
                        ['name' => 'C#', 'icon' => null, 'level' => 'related', 'kind' => 'linguagem'],
                        ['name' => 'Golang', 'icon' => 'go', 'level' => 'related', 'kind' => 'linguagem'],
                        ['name' => 'Python', 'icon' => 'python', 'level' => 'related', 'kind' => 'linguagem'],
                        ['name' => 'Docker', 'icon' => 'docker', 'level' => 'related', 'kind' => 'devops'],
                        ['name' => 'AWS', 'icon' => 'amazonwebservices', 'level' => 'related', 'kind' => 'nuvem'],
                        ['name' => 'HTML5', 'icon' => 'html5', 'level' => 'related', 'kind' => 'web'],
                        ['name' => 'CSS3', 'icon' => 'css', 'level' => 'related', 'kind' => 'web'],
                        ['name' => 'Tailwind CSS', 'icon' => 'tailwindcss', 'level' => 'related', 'kind' => 'css'],
                        ['name' => 'Alpine.js', 'icon' => 'alpinedotjs', 'level' => 'related', 'kind' => 'js'],
                        ['name' => 'Redis', 'icon' => 'redis', 'level' => 'related', 'kind' => 'cache'],
                        ['name' => 'GitHub', 'icon' => 'github', 'level' => 'related', 'kind' => 'ferramenta'],
                        ['name' => 'Shell', 'icon' => 'gnubash', 'level' => 'related', 'kind' => 'script'],
                        ['name' => 'Datadog', 'icon' => 'datadog', 'level' => 'related', 'kind' => 'monitoramento'],
                        ['name' => 'Educacenso', 'icon' => null, 'level' => 'related', 'kind' => 'dados'],

                        // Indireta
                        ['name' => 'Java', 'icon' => 'openjdk', 'level' => 'indirect', 'kind' => 'linguagem'],
                        ['name' => 'C', 'icon' => 'c', 'level' => 'indirect', 'kind' => 'linguagem'],
                        ['name' => 'Biometria', 'icon' => null, 'level' => 'indirect', 'kind' => 'hardware'],
                        ['name' => 'MariaDB', 'icon' => 'mariadb', 'level' => 'indirect', 'kind' => 'banco'],

                        // Operacional — painéis e servidores
                        ['name' => 'cPanel', 'icon' => 'cpanel', 'level' => 'operational', 'kind' => 'hospedagem'],
                        ['name' => 'WHM', 'icon' => 'cpanel', 'level' => 'operational', 'kind' => 'hospedagem'],
                        ['name' => 'Plesk', 'icon' => 'plesk', 'level' => 'operational', 'kind' => 'hospedagem'],
                        ['name' => 'Apache', 'icon' => 'apache', 'level' => 'operational', 'kind' => 'servidor'],
                        ['name' => 'Nginx', 'icon' => 'nginx', 'level' => 'operational', 'kind' => 'servidor'],
                        ['name' => 'Cloudflare', 'icon' => 'cloudflare', 'level' => 'operational', 'kind' => 'cdn'],
                        ['name' => 'Ubuntu', 'icon' => 'ubuntu', 'level' => 'operational', 'kind' => 'sistema'],
                        ['name' => 'Debian', 'icon' => 'debian', 'level' => 'operational', 'kind' => 'sistema'],
                        ['name' => 'SSH', 'logo' => 'images/tech/ssh.svg', 'level' => 'operational', 'kind' => 'acesso'],
                        ['name' => 'Let’s Encrypt', 'icon' => 'letsencrypt', 'level' => 'operational', 'kind' => 'ssl'],
                        ['name' => 'phpMyAdmin', 'icon' => 'phpmyadmin', 'level' => 'operational', 'kind' => 'admin'],
                        ['name' => 'VS Code', 'logo' => 'images/tech/vscode.svg', 'level' => 'operational', 'kind' => 'ide'],
                    ],
                ],
            ],
        ],
    ],

    'method' => [
        [
            'icon' => 'diagnose',
            'title' => 'Diagnosticar',
            'description' => 'Entendemos o contexto, os dados e o problema de negócio.',
        ],
        [
            'icon' => 'proposal',
            'title' => 'Propor',
            'description' => 'Escopo, prioridades e uma proposta objetiva de valor.',
        ],
        [
            'icon' => 'delivery',
            'title' => 'Construir',
            'description' => 'Software, integrações e painéis, com entrega incremental.',
        ],
        [
            'icon' => 'bi',
            'title' => 'Medir',
            'description' => 'Indicadores para acompanhar o resultado da gestão.',
        ],
        [
            'icon' => 'operate',
            'title' => 'Operar',
            'description' => 'Suporte, evolução e capacitação da equipe.',
        ],
    ],

    /*
    | Modelagem gerencial + técnica da experiência BURI-TI / Jader Gabriel
    */
    'expertise' => [
        'intro' => 'Gestão de projetos e capacitação com entrega técnica: sistemas, aprendizagem, dados e indicadores — do diagnóstico à operação.',
        /*
        | Experiência consolidada (trajetória / LinkedIn), distinta do portfólio de projetos abertos.
        */
        'consolidated' => [
            'eyebrow' => 'Trajetória consolidada',
            'title' => 'Educação corporativa e Moodle na prática',
            'intro' => 'Experiência operacional e consultiva já entregue: ambientes Moodle em escala, implementação de AVA e capacitação de equipes. A trajetória completa está no LinkedIn.',
            'note' => 'Períodos e contexto na trajetória pública.',
            'linkedin_label' => 'Ver no LinkedIn',
            'items' => [
                [
                    'icon' => 'train',
                    'title' => 'Educação corporativa em escala',
                    'description' => 'Jornadas de aprendizagem para dezenas de milhares de colaboradores, indicadores para a gestão e operação contínua do ambiente de capacitação.',
                ],
                [
                    'icon' => 'code',
                    'title' => 'Implementação e gestão de Moodle',
                    'description' => 'Implantação, administração e evolução do AVA: cursos, papéis, integrações e suporte — inclusive consultoria em educação corporativa e segurança do trabalho.',
                ],
                [
                    'icon' => 'project',
                    'title' => 'Conteúdo, WordPress e integrações',
                    'description' => 'Integrações entre Moodle, WordPress, e-commerce educacional e bases de gestão — do conteúdo à operação.',
                ],
            ],
        ],
        'managerial' => [
            [
                'title' => 'Análise de Sistemas e Projetos',
                'level' => 95,
                'description' => 'Levantamento de requisitos, escopo, priorização e alinhamento entre negócio e TI.',
            ],
            [
                'title' => 'Gestão ágil de entregas',
                'level' => 90,
                'description' => 'Planejamento, acompanhamento e comunicação com stakeholders em ciclos curtos.',
            ],
            [
                'title' => 'Educação corporativa e Moodle',
                'level' => 92,
                'description' => 'Gestão de AVA Moodle, jornadas de aprendizagem em escala e capacitação de equipes.',
            ],
            [
                'title' => 'Governança de dados educacionais',
                'level' => 85,
                'description' => 'Indicadores por município, qualidade de base e apoio à decisão da gestão pública/privada.',
            ],
        ],
        'technical' => [
            [
                'group' => 'Backend e web',
                'items' => ['PHP', 'Laravel', 'Blade', 'Ruby on Rails', 'APIs REST', 'Filas e jobs'],
            ],
            [
                'group' => 'LMS, CMS e conteúdo',
                'items' => ['Moodle', 'WordPress', 'Integração Moodle e WordPress', 'E-commerce educacional', 'AVAs corporativos'],
            ],
            [
                'group' => 'Dados e BI',
                'items' => ['Power BI', 'Modelagem dimensional', 'ETL / importações', 'Dashboards', 'SQL analítico'],
            ],
            [
                'group' => 'Bases e infraestrutura',
                'items' => ['MySQL', 'PostgreSQL', 'Linux', 'AWS', 'Docker (ambientes)', 'Integrações multi-base'],
            ],
            [
                'group' => 'Ecossistema educacional',
                'items' => ['i-Educar', 'Educacenso/INEP', 'Biometria / catracas', 'Monitoramento (Pulse)', 'Relatórios avançados'],
            ],
            [
                'group' => 'Outras linguagens e práticas',
                'items' => ['Java', 'Python', 'JavaScript', 'Shell', 'C (bases acadêmicas)', 'DevOps'],
            ],
        ],
        'bi' => [
            [
                'title' => 'Power BI + i-Educar',
                'description' => 'Pacote de BI para transformar dados operacionais em painéis de gestão escolar e indicadores.',
            ],
            [
                'title' => 'Servlitcys — análise municipal',
                'description' => 'Plataforma Laravel com painéis por município e conexão a bases i-Educar.',
            ],
            [
                'title' => 'Moodle e aprendizagem corporativa',
                'description' => 'Operação e consultoria de AVA Moodle, indicadores para gestores e integração com conteúdo WordPress.',
            ],
            [
                'title' => 'Importação Educacenso',
                'description' => 'Pipeline de importação INEP/Educacenso para alimentar a base i-Educar com consistência.',
            ],
            [
                'title' => 'Monitoramento operacional',
                'description' => 'Pulse e relatórios avançados para acompanhar saúde do sistema e uso em produção.',
            ],
        ],
    ],

    'portfolio' => [
        [
            'name' => 'Servlitcys',
            'category' => 'BI & Painéis',
            'information' => 'Plataforma web Laravel para dados educacionais por município: painéis, análise e ligação a bases i-Educar por cidade (MySQL ou PostgreSQL conforme a configuração).',
            'website_url' => 'https://analise.serventecassessoria.com.br',
            'github_url' => null,
            'stack' => ['Laravel', 'PHP', 'MySQL', 'PostgreSQL', 'Dashboards'],
            'status' => 'active',
            'is_public' => true,
            'logo_path' => 'images/projects/servlitcys.svg',
            'sort_order' => 1,
        ],
        [
            'name' => 'i-Educar Power BI',
            'category' => 'Business Intelligence',
            'information' => 'Pacote de BI para o i-Educar: exposição e organização de dados para indicadores e acompanhamento gerencial no Power BI.',
            'website_url' => null,
            'github_url' => 'https://github.com/JaderGabriel/i-educar-powerbi-package',
            'stack' => ['PHP', 'Power BI', 'i-Educar', 'SQL'],
            'status' => 'active',
            'is_public' => true,
            'sort_order' => 2,
        ],
        [
            'name' => 'i-Educar Relatórios Avançados',
            'category' => 'Relatórios e documentos',
            'information' => 'Pacote open-source para o i-Educar: relatórios e documentos em PDF (Dompdf, sem Jasper/Java), Excel, menus temáticos e validação pública por QR Code (certificados, boletins, fichas, atas e indicadores).',
            'website_url' => null,
            'github_url' => 'https://github.com/JaderGabriel/i-educar-advreport-package',
            'stack' => ['PHP', 'Laravel', 'i-Educar', 'Dompdf', 'Excel'],
            'status' => 'active',
            'is_public' => true,
            'repo_is_private' => false,
            'featured_on_home' => true,
            'featured_sort' => 10,
            'sort_order' => 2,
        ],
        [
            'name' => 'i-Educar Pulse',
            'category' => 'Monitoramento',
            'information' => 'Pacote de monitoramento para i-Educar, apoiando operação contínua e visibilidade sobre o ambiente em produção.',
            'website_url' => null,
            'github_url' => 'https://github.com/JaderGabriel/i-educar-pulse-package',
            'stack' => ['PHP', 'i-Educar', 'Observabilidade'],
            'status' => 'active',
            'is_public' => true,
            'sort_order' => 3,
        ],
        [
            'name' => 'GIDE',
            'category' => 'Integração',
            'information' => 'Ponte lógica entre i-Educar e controle de acesso — integração de fluxos educacionais com segurança física/lógica.',
            'website_url' => null,
            'github_url' => 'https://github.com/JaderGabriel/GIDE',
            'stack' => ['Laravel', 'Blade', 'i-Educar', 'Integrações'],
            'status' => 'active',
            'is_public' => true,
            'sort_order' => 4,
        ],
        [
            'name' => 'Catraca & Frequência',
            'category' => 'Integração',
            'information' => 'Integração i-Educar ↔ GIDE ↔ Biometria para registo de frequência e controlo de acesso em ambiente escolar.',
            'website_url' => null,
            'github_url' => 'https://github.com/JaderGabriel/i-educar-catraca-frequencia-package',
            'stack' => ['PHP', 'Biometria', 'i-Educar', 'GIDE'],
            'status' => 'active',
            'is_public' => true,
            'sort_order' => 5,
        ],
        [
            'name' => 'Importação Educacenso',
            'category' => 'Dados / ETL',
            'information' => 'Importa dados do INEP/Educacenso para o i-Educar (1ª etapa), reduzindo trabalho manual e erros de carga.',
            'website_url' => null,
            'github_url' => 'https://github.com/JaderGabriel/i-educar-educacenso-import-package',
            'stack' => ['PHP', 'ETL', 'INEP', 'i-Educar'],
            'status' => 'active',
            'is_public' => true,
            'sort_order' => 6,
        ],
        [
            'name' => 'Eduque',
            'category' => 'Gestão educacional',
            'information' => 'Sistema de Gestão Educacional open-source — projeto de TCC (2015), base da trajetória em software educacional.',
            'website_url' => null,
            'github_url' => 'https://github.com/JaderGabriel/Eduque',
            'stack' => ['PHP', 'SGE', 'Open Source'],
            'status' => 'done',
            'is_public' => true,
            'sort_order' => 7,
        ],
        [
            'name' => 'ProEvent',
            'category' => 'Gestão',
            'information' => 'Sistema de Gestão de Eventos — organização de atividades, participantes e operação de eventos.',
            'website_url' => null,
            'github_url' => 'https://github.com/JaderGabriel/ProEvent',
            'stack' => ['PHP', 'Gestão de Eventos'],
            'status' => 'done',
            'is_public' => true,
            'repo_is_private' => false,
            'sort_order' => 8,
        ],
        [
            'name' => 'Odin',
            'category' => 'LMS / Moodle',
            'information' => 'Sistema de gestão para ambiente Moodle: operação, administração e apoio à aprendizagem em repositório privado — sem exposição pública de código.',
            'website_url' => null,
            'github_url' => 'https://github.com/JaderGabriel/Odin',
            'stack' => ['PHP', 'Moodle', 'LMS', 'MySQL'],
            'status' => 'active',
            'is_public' => true,
            'repo_is_private' => true,
            'sort_order' => 12,
        ],
        [
            'name' => 'Painéis municipais sob contrato',
            'category' => 'BI confidencial',
            'information' => 'Modelagem e painéis Power BI para gestão educacional municipal: indicadores por escola, matrícula e operação. Código e dados sob NDA — repositório privado, sem link público.',
            'website_url' => null,
            'github_url' => null,
            'stack' => ['Power BI', 'SQL', 'i-Educar', 'ETL'],
            'status' => 'active',
            'is_public' => true,
            'repo_is_private' => true,
            'sort_order' => 9,
        ],
        [
            'name' => 'Customizações i-Educar (cliente)',
            'category' => 'Software sob NDA',
            'information' => 'Pacotes e adaptações Laravel/PHP para fluxos específicos do cliente (matrícula, frequência, relatórios). Entrega em repositório privado; descrição pública sem exposição de código.',
            'website_url' => null,
            'github_url' => null,
            'stack' => ['Laravel', 'PHP', 'i-Educar', 'Integrações'],
            'status' => 'active',
            'is_public' => true,
            'repo_is_private' => true,
            'sort_order' => 10,
        ],
        [
            'name' => 'Integrações operacionais privadas',
            'category' => 'Integração confidencial',
            'information' => 'Pontes entre sistemas educacionais, biometria e operações internas do contratante. Portfólio descreve a capacidade; repositório e endpoints permanecem privados.',
            'website_url' => null,
            'github_url' => null,
            'stack' => ['APIs', 'Laravel', 'Biometria', 'MySQL'],
            'status' => 'active',
            'is_public' => true,
            'repo_is_private' => true,
            'sort_order' => 11,
        ],
    ],
];
