<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Language" content="en">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Documentation - If you have any questions or suggestions, feel free to drop us an email at info@edutams.net</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no"
    />
    <meta name="description" content="If you have any questions or suggestions, feel free to drop us an email at info@edutams.net">
    <!-- Disable tap highlight on IE -->
    <meta name="msapplication-tap-highlight" content="no">
    <link href="/assets_docs/main.1627cd2483d75a43e2be.css" rel="stylesheet">
    <style>
        .w3-code {
            border-left: 4px solid rgb(238,95,91);
            padding: 10px 10px 1px;
            margin-bottom:20px;
        }

    </style>
</head>
<body>
<div class="app-container app-theme-white">
    <div class="app-main">
        <div class="app-main__outer">
            <div class="app-page-title">
                <div class="container fiori-container">
                    <div class="page-title-wrapper">
                        <div class="page-title-heading">
                            <div>
                                Documentation
                                <div class="page-title-subheading">If you have any questions or suggestions, feel free to drop us an email at info@edutams.net
                                </div>
                            </div>
                        </div>
                        <div class="page-title-actions">
                            <a href="https://helpdesk.edutams.net" target="_parent" class="btn-shadow btn btn-wide btn-primary">
                                    <span class="btn-icon-wrapper pr-1 opacity-7">
                                        <i class="fa fa-envelope-o"></i>
                                    </span>
                                Support Center
                            </a>
                        </div>        
                    </div>
                </div>
            </div>            
            <div class="app-main__inner p-0">
                <div class="container fiori-container">
                    <div class="app-inner-layout chat-layout">
                        <div class="app-inner-layout__wrapper row-fluid no-gutters">
                            <div class="app-inner-layout__sidebar bg-transparent card">
                                <div class="p-3 stick-to-parent">
                                    <div class="dropdown-menu nav p-0 dropdown-menu-inline dropdown-menu-rounded dropdown-menu-hover-primary">
                                        <h6 tabindex="-1" class="pt-0 dropdown-header">Docs Menu</h6>
                                        <a href="#docs-tab-1" data-toggle="tab" tabindex="0" class="mb-1 active dropdown-item">Introduction</a>
                                        <a href="#docs-tab-2" data-toggle="tab" tabindex="0" class="mb-1 dropdown-item">Getting School Information</a>
                                        <a href="#docs-tab-3" data-toggle="tab" tabindex="0" class="mb-1 dropdown-item">Generate Learner's ID</a>
                                        <a href="#docs-tab-4" data-toggle="tab" tabindex="0" class="mb-1 dropdown-item">Synchronize Students' data</a>
                                        <a href="#docs-tab-5" data-toggle="tab" tabindex="0" class="mb-1 dropdown-item d-none">Theming & Colors</a>
                                        <a href="#docs-tab-6" data-toggle="tab" tabindex="0" class="mb-1 dropdown-item d-none">Vue Components</a>
                                        <a href="#docs-tab-7" data-toggle="tab" tabindex="0" class="mb-1 dropdown-item d-none">Layout Modifiers</a>
                                        <a href="#docs-tab-8" data-toggle="tab" tabindex="0" class="mb-1 dropdown-item d-none">Routing & Navigation</a>                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 app-inner-layout__content card">
                                <div class="pb-5 pl-5 pr-5 pt-3">
                                    <div class="mobile-app-menu-btn mb-3">
                                        <button type="button" class="hamburger hamburger--elastic"><span class="hamburger-box"><span class="hamburger-inner"></span></span></button>
                                    </div>
                                    <div class="tab-content">
                                        <div class="tab-pane active show" id="docs-tab-1">

                                            <h4>Introduction</h4>
                                            <div class="divider"></div>

                                            <h5>EduTAMS API Documentation</h5>
                                            <p>This documentation is meant to walk you through how to generate Learner's ID and  synchronize students' data from existing school portal onto the Ogun State Ministry's platform <b> (OGSERA)</b>.</p>
                                            <p>For Schools onboarded on our platform (https://edutams.net), we provide you with an easier way to synchronize your students’ data from your platform to <b>OGSERA</b>. However, we have developed this documentation to provide you the same right.</p>
                                            <p>This documentation will guide you through all the necessary process to smoothly synchronize your student's data.</p>

                                            <div class="divider"></div>

                                            <h4>Steps</h4>
                                            <p>Before you can effectively synchronize your students’ data, you must complete four (4) essential stages: </p>
                                            <p>They are properly organized in the tabs below. Click on each to find out what is expected of you.</p>
                                            <ol>
                                                <li>
                                                    <p>Getting your school information from the Ogun State Ministry of Education.</p>
                                                </li>
                                                <li>
                                                    <p>Getting Students' data ready for synchronization</p>
                                                </li>
                                                <li>
                                                    <p>Generating Learners ID .</p>
                                                </li>
                                                <li>
                                                    <p>Synchronizing  Students' data to <b>OGSERA</b> platform</p>
                                                </li>
                                            </ol>
                                            <div class="text-right">
                                                <a href="#docs-tab-2" data-toggle="tab" tabindex="0"  class="btn btn-primary">Next >> </a>
                                            </div>
                                            <div class="mt-5"></div>
                                        </div>
                                        <div class="tab-pane fade" id="docs-tab-2">
                                            <h4>Getting School Information</h4>
                                            <div class="divider"></div>
                                            <p>Visit the Ogun State Ministry of Education  to get your school information which includes: </p>
                                            <ol>
                                                <li><p>School Code</p></li>
                                                <li><p>Public key</p></li>
                                            </ol>
                                            <p>This Information will be used to make any request to the <b>API's</b> provided for verification. </p>
                                            <div class="text-right">
                                                <a href="#docs-tab-3" data-toggle="tab" tabindex="0"  class="btn btn-primary">Next >> </a>
                                            </div>
                                            <div class="mt-5"></div>
                                        </div>
                                        <div class="tab-pane fade" id="docs-tab-3">
                                            <h4>Generating Learners' ID  </h4>
                                            <div class="divider"></div>
                                                    
                                            <p>After getting your school information from the Ministry, You proceed to Generating Learners ID. Each learners ID should come in the format below</p>
                                            <p>Student's Entry Session + School Code + student's ID</p>
                                            
                                                <p class="font-weight-bold alert alert-warning" style="font-size: 20px; padding:10px; display:block; ">
                                                
                                                        <span style="color:green !important;">2019</span><span style="color:blue;">C14002</span><span style="color:red;">0001</span>
                                                
                                                </p>
                                            
                                            <h5>Description</h5>
                                            <ol>
                                                <li>
                                                    <p>
                                                        Student's Entry Session is the particular year that the student got admitted into school, this requires 
                                                        school to check the exact year a student get admitted into school.
                                                    </p>
                                                </li>
                                                <li>
                                                    <p>
                                                        School code gotten from the Ministry of Education
                                                    </p>
                                                </li>
                                                <li>
                                                    <p>
                                                        4-digit Students' Unique Number with leading zeros 0001</li>
                                                    </p>
                                            </ol>
                                            <div class="text-right">
                                                <a href="#docs-tab-4" data-toggle="tab" tabindex="0"  class="btn btn-primary">Next >> </a>
                                            </div>
                                            <div class="mt-5"></div>
                                        </div>
                                        <div class="tab-pane fade" id="docs-tab-4">
                                            <h4>
                                                Synchronizing Students' Data
                                            </h4>
                                            <div class="divider"></div>
                                            <div class="w3-code alert alert-danger">
                                                <p><b class="text-danger">NOTE</b>: <em>It is essential you complete the highlighted steps in the previous sections above before proceeding to this stage. Otherwise, you will not be able to obtain your intended outcome.</em></p>
                                            </div>
                                            <h6 class="text-primary">
                                                This section describes how to migrate your students records into the <b>OGSERA</b> Platform.
                                            </h6>
                                            <ol>
                                                <li>
                                                    <p>
                                                        Step 1 : Get School Programme and Class <br />
                                                        Make a <b>GET</b> request along with your school credentials to the  endpoint as shown below to get your school programme and class
                                                        <br /> 
                                                        https://ogsera.ogunstate.gov.ng/api/school-programmes-class/{school_code}/{public_key}<br />
                                                        Sample: <code>https://ogsera.ogunstate.gov.ng/api/school-programmes-class/C14002/PUB_S89727632HBFGD</code>
                                                    </p>
                                                    <div class="alert alert-danger">
    <pre>
    <code class="language-js">
        {
        "status": true,
            "data" [
                {
                    "name": "Senior Secondary Science",
                    "class_name": "SSS 1",
                    "class_programme_id": 14,
                    "class_desc": [
                        {
                            "progname": "Senior Secondary Science",
                            "p_code": "SS_SCIENCE",
                            "id": 5508,
                            "class_programme_id": 14,
                            "name": "A",
                            "class_desc_name": "A",
                        },
                    ]
                },                
            ]
        }
    </code>
    </pre>
                                                    </div>
                                                    
                                                </li>
                                                {{--  --}}
                                                <li>
                                                    <p>
                                                        Step 2 : Get Available Session Term <br />
                                                        Make a <b>GET</b> request to get all available session term on <b>OGSERA</b> using the endpoint below
                                                        <br /> 
                                                        https://ogsera.ogunstate.gov.ng/api/all-session-term/{school_code}/{public_key}<br />
                                                        Sample: <code>https://ogsera.ogunstate.gov.ng/api/all-session-term/C14002/PUB_S89727632HBFGD</code>
                                                    </p>
                                                    <div class="alert alert-danger">
    <pre>
    <code class="language-js">
        {
            "status": true,
            "data": [
                {
                    "session_term_id": 19,
                    "session_name": "2021/2022",
                    "term_name": "First Term",
                    "status": "active"
                },
                {
                    "session_term_id": 20,
                    "session_name": "2021/2022",
                    "term_name": "Second Term",
                    "status": "inactive"
                },
                {
                    "session_term_id": 16,
                    "session_name": "2020/2021",
                    "term_name": "First Term",
                    "status": "inactive"
                },
                {
                    "session_term_id": 17,
                    "session_name": "2020/2021",
                    "term_name": "Second Term",
                    "status": "inactive"
                },
                {
                    "session_term_id": 18,
                    "session_name": "2020/2021",
                    "term_name": "Third Term",
                    "status": "inactive"
                },
                {
                    "session_term_id": 13,
                    "session_name": "2019/2020",
                    "term_name": "First Term",
                    "status": "inactive"
                },
                {
                    "session_term_id": 14,
                    "session_name": "2019/2020",
                    "term_name": "Second Term",
                    "status": "inactive"
                },
                {
                    "session_term_id": 15,
                    "session_name": "2019/2020",
                    "term_name": "Third Term",
                    "status": "inactive"
                }
            ]
        }
    </code>
    </pre>
                                                    </div>
                                                    
                                                </li>
                                                {{--  --}}
                                                <li>
                                                    <p>
                                                        Step 3 : Get Student Record and Add to Class <br />
                                                        Get your students' record and add them to the available classes following the format in class_desc section <code>"id": 5508</code>
                                                    </p>
    <div class="alert alert-danger">
        <pre>
            <code class="language-js">
                {
                    "registration" : {
                            "session_term_id": 3,
                            "class_id": 5508
                        },
                        "student" : [
                            {
                                "Surname": "Kodaolu",
                                "first_name": "Idris",
                                "middle_name": "A",
                                "gender": "male",
                                "learner_id": "2021C140020001",
                                "dob": "2012-08-21"
                            }, 
                            {
                                "Surname": "Olanrewaju",
                                "first_name": "Jeremiah",
                                "middle_name": "Onaara",
                                "gender": "male",
                                "learner_id": "2021C140020277",
                                "dob": "2009-08-21"
                            },
                            #...                
                        ]
                    }
            </code>
        </pre>
    </div>
                                                </li>
                                                <li>
                                                    <p>
                                                        Step 4 : <br />
                                                        Make a <b>POST</b> request to the endpoint below, following the payload format in the above structure <br />
                                                        https://ogsera.ogunstate.gov.ng/api/synchronize/{school_code}/{public_key}<br />
                                                        Sample: <code>https://ogsera.ogunstate.gov.ng/api/synchronize/C14002/PUB_S89727632HBFGD</code>
                                                    </p>
                                                </li>
                                                <li>
                                                    <p>
                                                        Hooray!!!... You have succesfully added your students to the <b>OGSERA</b> Platform
                                                    </p>
                                                </li>
                                            </ol>

                                            <div class="mt-5"></div>
                                        </div>
                                        {{-- <div class="tab-pane fade" id="docs-tab-6">
                                            <h4>Vue Components</h4>
                                            <div class="divider"></div>

                                            <p>All Vue Components from ArchitectUI are imported and maintained in <code>node_modules</code> from <code>package.json</code> located in the project root. </p>
                                            <p>For a better control, consistency, modularity and scalability, most style related resources are maintained and integrated from <code>/src/assets/</code> folder.</p>

                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            cKEditor Vue
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>cKEditor Vue</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Forms/Components/Editors.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://github.com/ckeditor/ckeditor5-vue" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            FontAwesome Vue
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>FontAwesome Vue</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Elements/Icons.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://github.com/FortAwesome/vue-fontawesome" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Apex Charts Vue
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Apex Charts Vue</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Charts/ApexCharts.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://github.com/apexcharts/vue-apexcharts" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Bootstrap 4
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Bootstrap 4</b> can be found at the following location:
                                                        <div><code>src/assets/components/bootstrap4</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="http://getbootstrap.com" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Bootstrap 4 Vue
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Bootstrap 4 Vue</b> can be found at the following location:
                                                        <div><code>src/assets/components/bootstrap4</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://bootstrap-vue.js.org/" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            ChartJS Vue
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>ChartJS Vue</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Charts/Chartjs.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://vue-chartjs.org/" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            CountUp.js Vue
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>CountUp.js Vue</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Components/CountUp.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://www.npmjs.com/package/vue-countup-v2" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Linear Icons
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Linear Icons</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Elements/Icons.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://linearicons.com/" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Pe7 Icons
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Pe7 Icons</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Elements/Icons.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://www.npmjs.com/package/pe7-icon" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Toastr Vue
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Toastr Vue</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Components/Notifications.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://www.npmjs.com/package/vue-toastr" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Mask
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Mask</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Forms/Components/InputMask.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://www.npmjs.com/package/v-mask" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue
                                                        </h6>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://vuejs.org/" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Clipboards
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Clipboards</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Forms/Components/Clipboard.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://www.npmjs.com/package/vue-clipboards" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Color
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Color</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Forms/Components/Colorpicker.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://xiaokaike.github.io/vue-color/" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Country Flag
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Country Flag</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Elements/Icons.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://www.npmjs.com/package/vue-country-flag" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue CountUp V2
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue CountUp V2</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Components/CountUp.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://www.npmjs.com/package/vue-countup-v2" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Cropper.js
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Cropper.js</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Components/ImageCrop.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://www.npmjs.com/package/vue-cropperjs" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Element Loading
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Element Loading</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Elements/LoadingIndicators.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://www.npmjs.com/package/vue-element-loading" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Form Wizard
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Form Wizard</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Forms/Elements/Wizards.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://github.com/BinarCode/vue-form-wizard" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Full Calendar
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Full Calendar</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Components/Calendar.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://www.npmjs.com/package/vue-full-calendar" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue JS Toggle Button
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue JS Toggle Button</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Forms/Components/ToggleSwitch.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://github.com/euvl/vue-js-toggle-button" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Ladda
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Ladda</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Elements/Buttons/Standard.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://www.npmjs.com/package/vue-ladda" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Multiselect
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Multiselect</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Forms/Components/InputSelects.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://vue-multiselect.js.org/" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Notifications
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Notifications</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Components/Notifications.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://github.com/se-panfilov/vue-notifications" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Perfect Scrollbar
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Perfect Scrollbar</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Components/Scrollable.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://github.com/Degfy/vue-perfect-scrollbar" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Quill Editor
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Quill Editor</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Forms/Components/Editors.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://github.com/surmon-china/vue-quill-editor" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Rate
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Rate</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Components/Ratings.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://github.com/SinanMtl/vue-rate" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Router
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Router</b> can be found at the following location:
                                                        <div><code>src/router/index.js</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://router.vuejs.org/" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Select
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Select</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Forms/Components/InputSelects.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://github.com/sagalbot/vue-select" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Sidebar Menu
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Sidebar Menu</b> can be found at the following location:
                                                        <div><code>src/Layout/Components/Sidebar.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://www.npmjs.com/package/vue-sidebar-menu" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Slick
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Slick</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Components/Carousel.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://github.com/staskjs/vue-slick" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Slider Component
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Slider Component</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Components/Carousel.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://github.com/NightCatSama/vue-slider-component" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Sparklines
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Sparklines</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Charts/Sparklines.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://www.npmjs.com/package/vue-sparklines" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue SpinKit
                                                        </h6>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://github.com/TonPC64/vue-spinkit" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Sticky
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Sticky</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Forms/Elements/Sticky.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://www.npmjs.com/package/vue-sticky-directive" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Tabs Active Line
                                                        </h6>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://github.com/karambafe/vue-tabs-with-active-line" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Textarea Autosize
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b> Vue Textarea Autosize</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Forms/Components/TextareaAutosize.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://www.npmjs.com/package/vue-textarea-autosize" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Circle Progress
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Circle Progress</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Charts/Gauges.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://www.npmjs.com/package/vue2-circle-progress" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Datepicker
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Datepicker</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Forms/Components/Datepicker.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://www.npmjs.com/package/vue2-datepicker" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Dropzone
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Dropzone</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Forms/Components/Dropzone.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://rowanwins.github.io/vue-dropzone/docs/dist/" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Google Maps
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Google Maps</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Components/Maps.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://www.npmjs.com/package/vue2-google-maps" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Leaflet
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Leaflet</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Components/Maps.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://github.com/KoRiGaN/Vue2Leaflet" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vuelidate
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vuelidate</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Forms/Elements/Validation.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://github.com/monterail/vuelidate" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="card-border mb-3 text-center card">
                                                <div class="card-body">
                                                    <div class="card-title mb-1">
                                                        <h6 class="mb-3">
                                                            Vue Trend
                                                        </h6>
                                                    </div>
                                                    <div class="alert alert-warning fade show" role="alert">The source code for examples shown in demo for <b>Vue Trend</b> can be found at the following location:
                                                        <div><code>src/DemoPages/Charts/Sparklines.vue</code></div>
                                                    </div>
                                                    <div class="divider"></div>
                                                    <div class="text-center"><a class="btn btn-warning btn-shadow btn-pill btn-wide" href="https://github.com/QingWei-Li/vue-trend" target="_blank">View Documentation</a></div>
                                                </div>
                                            </div>
                                            <div class="mt-5"></div>
                                        </div>
                                        <div class="tab-pane fade" id="docs-tab-7">
                                            <h4>Layout Modifiers</h4>
                                            <div class="divider"></div>

                                            <p>ArchitectUI has built-in CSS helper classes that modify the layout components positions.</p>
                                            <p>These CSS helper classes need to be added to the element that has the <code>app-container</code> CSS class.
                                                The path to the ArchitectUI App Container Component can be found in one of the layout wrappers from: <code>src/Layout/Wrappers</code>.</p>
                                            <p>Check out the available modifiers list below:</p>
                                            <h6 class="text-primary">App Container Modifiers
                                                <small>( <code>.app-container</code> )</small>
                                            </h6>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-hover">
                                                    <thead>
                                                    <tr>
                                                        <th style="width: 250px;">CSS Helper Class</th>
                                                        <th style="width: 250px;">Modified Component</th>
                                                        <th>Description</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>
                                                            <code>closed-sidebar</code>
                                                        </td>
                                                        <td>
                                                            Sidebar ( <code>.app-sidebar</code> )
                                                        </td>
                                                        <td>
                                                            Makes the Sidebar Component initially closed, with only the icons available. If the <code>fixed-sidebar</code> is active the Sidebar will open as an overlay over the main content.
                                                            <p>If the Sidebar is static and not fixed, it will push the main content area to the right, on hover.</p>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <code>fixed-footer</code>
                                                        </td>
                                                        <td>
                                                            Footer ( <code>.app-footer</code> )
                                                        </td>
                                                        <td>
                                                            Makes the Footer Component positioned bottom fixed/sticky.
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <h6 class="text-primary">Sidebar
                                                <small>( <code>.app-sidebar</code> )</small>
                                            </h6>
                                            <p>These CSS helper classes need to be added to the element that has the <code>app-sidebar</code> CSS class.
                                            The path to the ArchitectUI Sidebar Container Component is: <code>src/Layout/Components/Sidebar.vue</code>.</p>
                                            <p>Check out the available modifiers list below:</p>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-hover">
                                                    <thead>
                                                    <tr>
                                                        <th style="width: 250px;">CSS Helper Class</th>
                                                        <th style="width: 250px;">Modified Component</th>
                                                        <th>Description</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>
                                                            <code>sidebar-shadow</code>
                                                        </td>
                                                        <td>
                                                            Sidebar ( <code>.app-sidebar</code> )
                                                        </td>
                                                        <td>
                                                            Adds a drop shadow for the Sidebar Component.
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>


                                            <h6 class="text-primary">Header
                                                <small>( <code>.app-header</code> )</small>
                                            </h6>
                                            <p>These CSS helper classes need to be added to the element that has the <code>app-header</code> CSS class.
                                                The path to the ArchitectUI Header Container Component is: <code>src/Layout/Components/Header.vue</code>.</p>
                                            <p>Check out the available modifiers list below:</p>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-hover">
                                                    <thead>
                                                    <tr>
                                                        <th style="width: 250px;">CSS Helper Class</th>
                                                        <th style="width: 250px;">Modified Component</th>
                                                        <th>Description</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>
                                                            <code>header-shadow</code>
                                                        </td>
                                                        <td>
                                                            Header ( <code>.app-header</code> )
                                                        </td>
                                                        <td>
                                                            Adds a drop shadow for the Header Component.
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div class="mt-5"></div>
                                        </div>
                                        <div class="tab-pane fade" id="docs-tab-8">
                                            <h4>Vue Routing & Navigation</h4>
                                            <div class="divider"></div>
                                            <p>ArchitectUI uses the Vue router for navigation: <code>vue-router</code>. The Sidebar component navigation menu uses the <code>vue-sidebar-menu</code> component.</p>
                                            <p>The Demo navigation arrays are defined in <code>src/Layout/Components/Sidebar.vue</code></p>
                                        </div>  --}}
                                        <div class="app-wrapper-footer">
                                            <div class="app-footer h-auto">
                                                <div class="container fiori-container text-center">
                                                    <div class="p-3">
                                                        Copyright 2022 &copy; edutams.net
                                                    </div>
                                            </div>
                                        </div>
                                        </div>            
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript" src="/assets_docs/scripts/main.1627cd2483d75a43e2be.js"></script></body>
</html>
