<template>
  <transition name="fade" mode="out-in">
    <div>
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <div class="container-fluid" v-if="award_type == 1 || award_type ==2">
            <div class="row">
                <div class="card">
                    <div class="row">
                        <div class="col-9"></div>
                        <div class="col-3">
                            <button type="button" @click="print();passData()" class="btn btn-success float-right mt-3 mr-3">Print Form</button>
                        </div>
                    </div>
                    <div class="card-body" >
                        <form action="">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1">Fullname</span>
                                        </div>
                                        <input disabled type="text" v-model="form.full_name" class="form-control" aria-label="Username" aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1">Mobile No</span>
                                        </div>
                                        <input disabled type="number" v-model="form.phone_no" class="form-control"  aria-label="Username" aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <label class="input-group-text" for="inputGroupSelect01">State of Origin</label>
                                        </div>
                                        <input disabled type="text" v-model="form.state_of_origin" class="form-control" aria-label="Username" aria-describedby="basic-addon1">                                 
                                    </div>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <label class="input-group-text" for="inputGroupSelect01">Current Employment LGA</label>
                                        </div>
                                        <input disabled type="text" v-model="form.lga_of_employment" class="form-control" aria-label="Username" aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1">TRCN No.</span>
                                        </div>
                                        <input disabled type="number" v-model="form.trcn" class="form-control" aria-label="" aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <label class="input-group-text" for="inputGroupSelect01">Division</label>
                                        </div>
                                        <input disabled type="text" v-model="form.division" class="form-control" aria-label="" aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1">{{(form.award_type_id == 1)?"Years of Teaching Experience":"Year of Admin Experience"}}</span>
                                        </div>
                                        <input disabled type="number" v-model="form.years_of_exp" class="form-control" aria-label="" aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <label class="input-group-text" for="inputGroupSelect01">Have Criminal Record?</label>
                                        </div>
                                        <select disabled class="custom-select" id="inputGroupSelect01" v-model="form.criminal_rec">
                                            <option selected>-Select Answer-</option>
                                            <option value="yes">Yes</option>
                                            <option value="no">No</option>
                                        </select>
                                    </div>
                                    <div class="input-group mb-3">
                                        <strong>Decribe your contribution to community and learner's performance</strong>
                                        <textarea disabled rows="4" v-model="form.contribution_to_community" class="form-control" aria-label="With textarea"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <label class="input-group-text" for="inputGroupSelect01">Gender</label>
                                        </div>
                                        <select disabled class="custom-select" id="inputGroupSelect01" required v-model="form.gender">
                                            <option selected >-Select Gender-</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1">Email</span>
                                        </div>
                                        <input disabled type="email" v-model="form.email" class="form-control" aria-label="Username" aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <label class="input-group-text" for="inputGroupSelect01">LGA of Origin</label>
                                        </div>
                                        <input disabled type="text" v-model="form.lga_of_origin" class="form-control"  aria-label="Username" aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <label class="input-group-text" for="inputGroupSelect01">School LGA</label>
                                        </div>
                                        <input disabled type="text" v-model="form.lga_of_sch" class="form-control" aria-label="Username" aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1">School Name</span>
                                        </div>
                                        <input disabled type="text" v-model="form.sch_name" class="form-control" aria-label="Username" aria-describedby="basic-addon1">
                                    </div>
                                    
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1">Date Posted to Sch.</span>
                                        </div>
                                        <input disabled type="date" v-model="form.date_posted_to_sch" class="form-control"  aria-label="" aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group mb-3" v-if="form.award_type_id ==1">
                                        <div class="input-group-prepend">
                                            <label class="input-group-text" for="inputGroupSelect01">Class Taught</label>
                                        </div>
                                        <input disabled type="text" v-model="form.name" class="form-control" aria-label="" aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group mb-2">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1">If have Criminal Record</span>
                                        </div>
                                        <textarea rows="3" @input="getWordCount" :disabled="form.criminal_rec != 'yes'" v-model="form.criminal_desc" class="form-control" aria-label="With textarea" id="countValue"></textarea>
                                    </div>
                                    <div class="input-group mb-3">
                                        <strong>
                                            In not more than 150 words describe your teaching philosophy
                                            <span class="badge badge-warning"> {{(wordCount ? wordCount : 0)+' word(s)'}} </span>
                                        </strong>
                                        <textarea disabled @input="getWordCount" v-model="form.teaching_philosophy" class="form-control" aria-label="With textarea" id="countValue"></textarea>
                                    </div>
                                    
                                </div>
                                <div class="col-md-4">
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1">DOB</span>
                                        </div>
                                        <input disabled type="date" v-model="form.dob" class="form-control"  aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend ">
                                            <span class="input-group-text">Home Address</span>
                                        </div>
                                        <textarea disabled v-model="form.home_address" class="form-control" aria-label="With textarea"></textarea>
                                    </div>
                                    
                                    <div class="input-group mb-4">
                                        <div class="input-group-prepend">
                                            <label class="input-group-text" for="inputGroupSelect01">Latest Edu. Qualification</label>
                                        </div>
                                        <input disabled  v-model="form.edu_qualification" type="text" class="form-control" placeholder="Enter Qualifications" aria-label="" aria-describedby="basic-addon1">

                                    </div>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Sch. Address</span>
                                        </div>
                                        <textarea disabled v-model="form.school_address" class="form-control" aria-label="With textarea"></textarea>
                                    </div>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1">Date of 1st Appointment</span>
                                        </div>
                                        <input disabled type="date" v-model="form.date_of_first_appointment" class="form-control" aria-label="" aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group mb-3" v-if="form.award_type_id ==1" >
                                        <div class="input-group-prepend">
                                            <label class="input-group-text" for="inputGroupSelect01">Subject Taught</label>
                                        </div>
                                        <input disabled type="text" v-model="form.subject_name" class="form-control" aria-label="" aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="alert alert-success p-2 mt-1" role="alert">
                                            <strong>
                                                👇🏿 List of all Awards/Recognitions applicant has recieved between 2016 - 2021 <br>
                                            </strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-3 alert alert-info" v-if="form.award_recognition !=null">
                                        <strong> Awards:</strong> 
                                        &nbsp; 
                                        <span v-for="(p,i) in form.award_recognition" :key="i">
                                            {{p}},
                                        </span>
                                    </div>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1">Score</span>
                                        </div>
                                        <input disabled type="text" v-model="form.scores" placeholder="You Are Yet To Score Applicant" class="form-control" aria-label="" aria-describedby="basic-addon1">
                                    </div>
                                </div>
                            </div>
                            <!-- Award_type_id 2 stands for best admin -->
                            <div v-if="form.award_type_id ==2">
                                <h6><strong>Positions Held With Date</strong></h6>
                                <hr>
                                <div class="container alert alert-info mt-3" v-if="form.position_held_with_date != null">
                                    <div class="row">
                                        <div v-for="(p,i) in form.position_held_with_date" :key="i">
                                            <strong> Position Held: </strong>{{ p.posittionHeld}} 
                                            &nbsp; &nbsp;
                                            <strong> Date: </strong>{{ p.posittionHeldDate}} 
                                            &nbsp; &nbsp;
                                        </div>
                                    </div>
                                </div>
                                
                                <hr>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>
                                        <p> How has this philosophy influenced your teaching? (Give Specific examples)</p>
                                    </strong>
                                    <div class="form-group">
                                        <textarea disabled v-model="form.philosophy_effect" class="form-control" rows="5" id="comment"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <strong>
                                        <p> Briefly explain why you should be considered as the Best Teacher: </p>
                                    </strong>
                                    <div class="form-group">
                                        <textarea disabled v-model="form.why_you" class="form-control" rows="5" id="comment"></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <h3>Document Download Section</h3>
                            <hr>
                                <div class="row text-center pt-3" v-if="form.essay_file_name != null">
                                    <div class="col-md-4 right-border mb-5">
                                        <p><strong>Essay on strategics approach in teaching learners</strong></p>
                                        <a :href="'/storage/'+form.essay_file_name" class="btn btn-success" download >Download</a>
                                    </div>
                                    <div class="col-md-4 right-border mb-5" v-if="form.cv_file_name!=null">
                                    <p> <strong class="" > CV </strong></p>
                                    <a :href="'/storage/'+form.cv_file_name" class="btn btn-success" download >Download</a>
                                    </div>
                                    <div class="col-md-4 right-border mb-5" v-if="form.credentials_file_name!=null">
                                        <p><strong>Credentials</strong> </p>
                                    <a :href="'/storage/'+form.credentials_file_name" class="btn btn-success" download >Download</a>
                                    <!-- </div> -->
                                    
                                    
                                </div>
                            <hr>
                                    <div class="col-md-4 right-border mb-5" v-if="form.awards_file_name!=null">
                                        <p><strong>Picture of Award/Commendation</strong></p>
                                        <a :href="'/storage/'+form.awards_file_name" class="btn btn-success" download >Download</a>
                                    </div>
                                    <div class="col-md-4 right-border mb-5" v-if="form.publications_file_name!=null">
                                        <p><strong>Publication or Journal</strong> </p>
                                        <a :href="'/storage/'+form.publications_file_name" class="btn btn-success" download >Download</a>
                                    </div>
                                    <div class="col-md-4 mb-5" v-if="form.trc__file_name!=null">
                                        <p><strong>TRC Certificate </strong></p>
                                        <a :href="'/storage/'+form.trc__file_name" class="btn btn-success" download >Download</a>
                                    </div>
                                    
                                    
                                </div>
                            <hr>
                            <!-- SCORE Button -->
                            <div class="mx-auto">
                                <button 
                                    type="button" 
                                    @click="$bvModal.show('score-applicant'); setCurrentData(form)" 
                                    class="btn btn-success mx-auto"
                                    >
                                    Score Applicant
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>  
        <div class="col-md-12" v-if="award_type_id == 3">
            <div class="card shadow">
                <div class="row">
                    <div class="col-9"></div>
                    <div class="col-3">
                        <button type="button" @click="passData();print()" class="btn btn-success float-right mt-3 mr-3">Print Form</button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="" >
                        <div class="row">
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Sch. Name</span>
                                    </div>
                                    <input type="text" disabled v-model="form2.sch_name" class="form-control" placeholder="Enter Your School Name" aria-label="Username" aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Mobile No</span>
                                    </div>
                                    <input type="number" disabled v-model="form2.phone_no" class="form-control" placeholder="08011223344" aria-label="Username" aria-describedby="basic-addon1">
                                </div>
                                
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <label class="input-group-text" for="inputGroupSelect01">LGA</label>
                                    </div>
                                    <input type="text" disabled v-model="form2.lganame" class="form-control" aria-label="Username" aria-describedby="basic-addon1">
                                </div>
                                
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <label class="input-group-text" for="inputGroupSelect01">Division</label>
                                    </div>
                                    <select class="custom-select" id="inputGroupSelect01" disabled v-model="form2.state_division">
                                        <option selected >-Select Division-</option>
                                        <option value="Egba"> Egba </option>
                                        <option value="Ijebu"> Ijebu </option>
                                        <option value="Remo" > Remo </option>
                                        <option value="Yewa" > Yewa </option>
                                    </select>
                                </div>
                                <div class="input-group mb-4">
                                    <strong>
                                        In not more than 150 words describe your administrative philosophy
                                        <span class="badge badge-warning"> {{(wordCount ? wordCount : 0)+' word(s)'}} </span>
                                    </strong>
                                    <textarea disabled @input="getWordCount" rows="4" v-model="form2.sch_philosophy" class="form-control" aria-label="With textarea" id="countValue"></textarea>
                                </div>
                                <div class="input-group mb-3 mt-1">
                                    <strong >Decribe your contribution to community and learner's performance</strong>
                                    <textarea disabled v-model="form2.contribution_to_community" class="form-control" rows="3" aria-label="With textarea"></textarea>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <label class="input-group-text" for="inputGroupSelect01">Type</label>
                                    </div>
                                    <select disabled class="custom-select" id="inputGroupSelect01" required v-model="form2.sch_type">
                                        <option selected >-Select School Type-</option>
                                        <option value="Single (Male)">Single (Male)</option>
                                        <option value="Single (Female)">Single (Female)</option>
                                        <option value="Mixed">Mixed</option>
                                    </select>
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Email</span>
                                    </div>
                                    <input disabled type="email" v-model="form2.email" class="form-control" placeholder="apply@edumoest.com" aria-label="Username" aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Total Student (Male)</span>
                                    </div>
                                    <input disabled type="number" v-model="form2.total_male_student" class="form-control" placeholder="Enter total number of male students" aria-label="Username" aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Total Student (Female)</span>
                                    </div>
                                    <input disabled type="number" v-model="form2.total_female_student" class="form-control" placeholder="Enter total number of male students" aria-label="Username" aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Total Teaching (Male)</span>
                                    </div>
                                    <input disabled type="number" v-model="form2.total_male_teaching" class="form-control" placeholder="Enter total number of male teachers" aria-label="Username" aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Total Teaching (Female)</span>
                                    </div>
                                    <input disabled type="number" v-model="form2.total_female_teaching" class="form-control" placeholder="Enter total number of female teachers" aria-label="Username" aria-describedby="basic-addon1">
                                </div>
                                


                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Total Non teaching (Male)</span>
                                    </div>
                                    <input disabled type="number" v-model="form2.total_male_non_teaching" class="form-control" placeholder="Enter total number of male non teaching staff" aria-label="Username" aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Total Non teaching (Female)</span>
                                    </div>
                                    <input disabled type="number" v-model="form2.total_female_non_teaching" class="form-control" placeholder="Enter total number of female non teaching staff" aria-label="Username" aria-describedby="basic-addon1">
                                </div>
                                
                                <div class="input-group mb-3">
                                    <strong> <label >Number of teachers that were exposed to Continous Professional Development programme in last 2 years</label></strong>
                                    <input disabled type="number" v-model="form2.exposed_teacher" class="form-control" placeholder="Enter Numbers " aria-label="" aria-describedby="basic-addon1">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Year of Establishment</span>
                                    </div>
                                    <input disabled type="date" v-model="form2.yoe" class="form-control" placeholder=""  aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend ">
                                        <span class="input-group-text">School Address</span>
                                    </div>
                                    <textarea disabled v-model="form2.sch_address" class="form-control" aria-label="With textarea"></textarea>
                                </div>
                                
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <label class="input-group-text" for="inputGroupSelect01">Latest Edu. Qualification</label>
                                    </div>
                                    <input disabled  v-model="form2.edu_qualification" type="text" class="form-control" placeholder="Enter Qualifications" aria-label="" aria-describedby="basic-addon1">

                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Sch. Address</span>
                                    </div>
                                    <textarea disabled v-model="form2.sch_address" class="form-control" aria-label="With textarea"></textarea>
                                </div>
                                
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="alert alert-success p-1 mt-1" role="alert">
                                            <strong>
                                            👇🏿 List of  all Awards/Recognitions applicants has recieved between 2016 - 2021 <br>
                                            </strong>
                                                <!-- 👇🏿 Please separate with a comma ( , ) if more than one  -->
                                            
                                        </div>
                                    </div>
                                </div>
                            
                                <div class="mt-3 alert alert-info" v-if="form2.award_recognition!=null">
                                    <strong> Awards:</strong> 
                                    &nbsp; 
                                    <span v-for="(p,i) in form2.award_recognition" :key="i">
                                        {{p}},
                                    </span>
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Score</span>
                                    </div>
                                    <input disabled type="text" v-model="form2.scores" placeholder="You Are Yet To Score Applicant" class="form-control" aria-label="" aria-describedby="basic-addon1">
                                </div>
                            </div>
                        </div>

                        <hr>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <strong>
                                    <p> How has this philosophy influenced your leadership? (Give Specific examples)</p>
                                </strong>
                                <div class="form-group">
                                    <textarea disabled v-model="form2.philosophy_influence" class="form-control" rows="5" id="comment"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <strong>
                                    <p> Briefly explain why you should be considered as the Best Administrator: </p>
                                </strong>
                                <div class="form-group">
                                    <textarea disabled v-model="form2.why_consider_you" class="form-control" rows="5" id="comment"></textarea>
                                </div>
                            </div>
                        </div>
                        <!-- <div>
                            <button class="btn btn-outline-success float-right" type="submit" >Submit</button>
                        </div> -->
                    </form>
                    <h3>Document Download Section</h3>
                    <hr>
                    <div class="row text-center pt-3">
                        <div class="col-md-3 right-border mb-5" v-if="form2.history_file_name != null">
                            <p><strong>Download Brief History</strong></p>
                        <a :href="'/storage/'+form2.history_file_name" class="btn btn-success" download >Download</a>

                        </div>
                        <div class="col-md-3 right-border mb-5" v-if="form2.essay_file_name != null">
                        <p> <strong class="" > Essay </strong></p>
                            <a :href="'/storage/'+form2.essay_file_name" class="btn btn-success" download >Download</a>
                        </div>
                        <div class="col-md-3 right-border mb-5" v-if="form2.awards_file_name != null">
                            <p><strong>Awards or Recommendation</strong> </p>
                            <a :href="'/storage/'+form2.awards_file_name" class="btn btn-success" download >Download</a>
                        </div>
                        <div class="col-md-3 mb-5" v-if="form2.prospectus_file_name != null">
                            <p><strong>Prospectus </strong></p>
                            <a :href="'/storage/'+form2.prospectus_file_name" class="btn btn-success" download >Download</a>
                        </div>
                        
                    <!-- </div> -->
                    <hr>
                    <!-- <div class="row text-center"> -->
                        <div class="col-md-4 right-border mb-5" v-if="form2.staff_list_file_name != null">
                            <p><strong>Staff list</strong></p>
                            <a :href="'/storage/'+form2.staff_list_file_name" class="btn btn-success" download >Download</a>
                        </div>
                        <div class="col-md-4 right-border mb-5" v-if="form2.time_table_file_name != null">
                            <p><strong>Time table</strong> </p>
                            <a :href="'/storage/'+form2.time_table_file_name" class="btn btn-success" download >Download</a>
                        </div>
                        <div class="col-md-3 mb-5 text-center" v-if="form2.infrastructure_file_name != null">
                            <p><strong>Infrastructure File</strong> </p>
                            <a :href="'/storage/'+form2.infrastructure_file_name" class="btn btn-success" download >Download</a>
                        </div>
                        
                    </div>
                    <hr>
                    <!-- SCORE Button -->
                    <div class="mx-auto">
                        <button 
                            type="button" 
                            @click="$bvModal.show('score-applicant'); setCurrentData(form2)" 
                            class="btn btn-success mx-auto"
                        >
                            Score Applicant
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- <b-modal id="score-applicant" hide-footer :title="'Score Applicant'+ ' '+ '( '+form.full_name ? form.full_name : form2.sch_name+' )'"> -->
        <b-modal id="score-applicant" hide-footer :title="'Score Applicant'">
            <scoreApplicant :my_modal="$bvModal" :current="current" />
        </b-modal>
        
        <vue-easy-print style="display:none;"
            tableShow
            ref="easyPrint"
        >
            <print_sch_application />
        </vue-easy-print>
    </div>
  </transition>
</template>

<script>
    import Main from '@/Layout/Wrappers/baseLayout'
    import PageTitle from '@/Layout/Components/PageTitle'
    import VuePerfectScrollbar from "vue-perfect-scrollbar";
    import VueElementLoading from "vue-element-loading";
    import Slick from "vue-slick";
    import Spinner from "vue-spinkit";
    import scoreApplicant from "./Partials/score-applicant";
    // import schScoreApplicant from "./Partials/sch-score-applicant";
    import vueEasyPrint from "vue-easy-print";
    // import print_application from './print_application';
    import print_sch_application from './print_sch_application';


    import SectionA from "@/Pages/Awards/ManageAwardsAndApplicants/BestAdmin/SectionA/Index";
    import SectionB from "@/Pages/Awards/ManageAwardsAndApplicants/BestAdmin/SectionB/Index";
    import Uploads from "@/Pages/Awards/ManageAwardsAndApplicants/BestAdmin/Uploads/Index";
    import Trend from "vuetrend";
    import Tabs from 'vue-tabs-with-active-line';

    import { library } from "@fortawesome/fontawesome-svg-core";
    import {
    faTrashAlt,
    faCheck,
    faCalendarAlt,
    faAngleDown,
    faAngleUp,
    faTh,
    } from "@fortawesome/free-solid-svg-icons";
    import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
    // import Uploads from '../../../Result/Uploads/Index.vue';

    library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);


    export default {
    props: [
         'award_type','applicant_id','award_type_id','sch_id'
    ],
    components: {
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        Slick,
        "font-awesome-icon": FontAwesomeIcon,
        trend: Trend,
        Spinner,
        SectionA,
        SectionB,
        Uploads,
        Tabs,
        Uploads,
        scoreApplicant,
        // schScoreApplicant,
        vueEasyPrint,
        // "print_application": print_application,
        "print_sch_application": print_sch_application
    },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "View Award Applicant",
    subheading:'',
    current:{},
    // currentt:{},
    icon: "pe-7s-lock icon-gradient bg-tempting-azure",
    currentTab: 'tab1',
    loading: false,
    wordCount:0,
    awardLists:[],
    countLetter:0,
    awVal:'',
    form:{},
    form2:{},
    lgas:{},
    states:{},
    lga_schools:{},
    originStateLga:{},
    // sch_id: '',
    latitude:'',
    longitude:'',
    applicant_data:{},
    sch_data:{}
  }),

  methods: {
    setCurrentData(data){
        this.current = data;
    },
      handleClick(newTab) {
        var tab = newTab.replace('tab', '')
        if(tab == '1'){
            this.currentTab = newTab;       
        }  
      },
      view_sch_data(){
        this.loading = true;
        axios.get('/awards/admin/manage-admin/get_school_data_to_view/'+this.sch_id+'/'+this.award_type_id)
        .then(res => {
            this.sch_data = res.data.data
            this.form2 = this.sch_data;
            this.checkApplicants();
            this.loading = false;
        }).catch( err => {
            this.loading = false;
        }).finally(()=>{this.loading = false})
      },
      view_applicant_data(){
        this.loading = true;
        axios.get('/awards/admin/manage-admin/get_applicants_data_to_view/'+this.applicant_id+'/'+this.award_type)
        .then(res => {
            this.applicant_data = res.data.data
            this.form = this.applicant_data 
            this.form.philosophy_effect= this.applicant_data.philosophy_influence;
            this.form.home_address = this.applicant_data.res_address;
            this.form.state_of_origin =this.applicant_data.stname;
            this.form.lga_of_origin = this.applicant_data.lganame;
            this.form.edu_qualification = this.applicant_data.qualifications;
            this.form.lga_of_employment= this.applicant_data.lganame;
            this.form.lga_of_sch= this.applicant_data.lganame;
            this.form.trcn = this.applicant_data.trcn_no;
            this.form.sch_name = this.applicant_data.school_name;
            this.form.division = this.applicant_data.state_division;
            this.form.date_of_first_appointment = this.applicant_data.date_first_appointment;
            this.form.years_of_exp = this.applicant_data.years_of_experience;
            this.form.criminal_rec = this.applicant_data.criminal_record;
            this.form.awards= this.applicant_data.award_recognition;
            this.form.philosophy_effect= this.applicant_data.philosophy_influence;
            this.form.why_you= this.applicant_data.why_consider_you;
            this.checkApplicants();
            this.loading = false; 
            eventBus.$emit("data", this.applicant_data)
          // toastr.success('Winner Selected for currnet session!!!');
        }).catch( err => {
            this.loading = false;
            // toastr.error('Unable to  set Applicant as winner');
        })
      },
      getWordCount(){
        let word = document.getElementById("countValue").value;
        this.wordCount = word.split(' ').filter(function(n) { return n != '' }).length;
      },
      getBadgeWords(e){
            let word = e.target.value

            if(word.length && word != ','){
                this.countLetter++
                

                if(word.charAt(this.countLetter -1) == ','){
                    
                    document.getElementById('awardBadges').innerHTML +=`<span class="badge badge-secondary badge-pill">${word.split(',').join('')}</span>`
                    this.awardLists.push(word.split(',').join(''))
                    this.awVal=''
                     this.countLetter=0
                }
            }
        },

        fetchMoestLgas() {
            let url = this.route('api.get_moest_lga');
            axios.get(url)
            .then(res => {
                this.lgas = res.data;
            })
        },
        checkApplicants(){
            if (this.award_type ==2) {
                this.subheading = 'View Best Admin Applicant'
            }else if(this.award_type ==1){
                this.subheading = 'View Best Teacher Applicant'
            }else{
                this.subheading = 'View Best School Applicant'
            }
        },
        print(){
            this.$refs.easyPrint.print()
        },
        passData(){
            if(this.award_type_id == 3){
                eventBus.$emit("data_sch", this.sch_data)
            }
            if(this.award_type == 1 || this.award_type == 2){
                eventBus.$emit("data", this.applicant_data)
            }
        },
        // print_school_data(){
        //     eventBus.$emit("data", this.sch_data)
        // }
  },
  mounted(){
     this.view_applicant_data()
     this.view_sch_data()
    //  alert(this.award_type_id)
    //   if (this.applicant_data) {
            
    //   }else{
    //         this.form2 = this.sch_data;
    //         this.checkApplicants();
    //   }
   
  }
};
</script>

<style scoped>
    .right-border{
        border-right: 2px solid lightgrey;
    }   
</style>