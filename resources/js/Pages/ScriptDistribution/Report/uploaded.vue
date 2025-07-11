<template>
  <transition name="fade" mode="out-in">
    <div class="table-responsive">
      <!-- <div class="alert alert-info float-left m-2">
        <strong>
           This page, gives a breakedown of the uploaded scores
        </strong>
      </div>  -->
      <button v-if="uploadedStudents.length" type="button" @click="print" class="btn btn-success float-right m-2 mr-3 mt-3">Print List</button>
          <table class="table" v-if="uploadedStudents.length">
              <thead>
                  <tr>
                      <th scope="col">#</th>
                      <th scope="col">Student Name</th>
                      <th scope="col">Bece Registration No.</th>
                      <th scope="col" v-if="uploadedStudents&&uploadedStudents[0].ca">CAS</th>
                      <th scope="col" v-if="uploadedStudents&&uploadedStudents[0].cbt">OBJ</th>
                      <th scope="col" v-if="uploadedStudents&&uploadedStudents[0].score">Theory </th>
                      <th scope="col" v-if="uploadedStudents&&uploadedStudents[0].ca&&uploadedStudents[0].cbt&&uploadedStudents[0].score">Total</th>
                  </tr>
              </thead>
              <tbody  v-for="(data, index) in uploadedStudents" :key="index">
                  <tr>
                      <th scope="row">{{index+1}}</th>
                      <td>
                        <div class="widget-content p-0">
                              <div class="widget-content-wrapper">
                                <div class="widget-content-left mr-3">
                                  <img
                                    width="42"
                                    height="50"
                                    :src="data.image"
                                    alt=""
                                    class="rounded"
                                  />
                                </div>
                                <div class="widget-content-left">
                                  <div class="widget-heading">
                                    {{ data.student_fullname}}
                                  </div>
                                  <div class="widget-subheading">
                                    {{ data.gender }} 
                                  </div>
                                </div>
                              </div>
                            </div>
                      </td>
                      <td class="td_center">{{data.application_number}}</td>
                      <td class="td_center" v-if="data.ca">{{data.ca?data.ca:'-'}}</td>
                      <td class="td_center" v-if="data.cbt">{{data.cbt?data.cbt:data.cbt}}</td>
                      <td class="td_center" v-if="data.score">{{data.score}}</td>
                      <td class="font-weight-bold td_center" 
                      v-if="uploadedStudents&&uploadedStudents[0].ca&&uploadedStudents[0].cbt&&uploadedStudents[0].score"
                      >{{Number(data.ca?data.ca:0) + Number(data.score?data.score:0) + Number(data.cbt=='-'?0:data.cbt)}}</td>

                      <!-- <td class="badge badge-pill badge-success mt-3">Uploaded</td> -->
                  </tr>
              </tbody>
          </table>
          <div class="d-block text-center card-footer" v-else>
              <div class="alert alert-info"> No record found!!!</div>
          </div>
        <vue-easy-print tableShow ref="easyPrint" style="display:none;">
          <div class="container">
            <!-- header begin -->
            <div class="row head-title">
              <div class="col-sm-12">
                <h4 class="text-center">OGUN STATE OF NIGERIA</h4>
              </div>
            </div>

            <div class="row">
              <div class="col-sm-12 content-with-logo">
                <h5 class="text-center">
                  <span id="span1" style="font-weight: 700"
                    >MINISTRY OF EDUCATION,</span
                  >
                  <img
                    class="img-flud rounded-circle logo order-sm-1"
                    src="https://res.cloudinary.com/crownbirthltd/image/upload/v1635591356/vuowlqitoazfixtwsbdr.jpg"
                    alt="image"
                  />
                  <span id="span1" style="font-weight: 650"
                    >SCIENCE & TECHNOLOGY ABEOKUTA.</span
                  >
                </h5>
                <h6 class="text-center font-weight-bold">{{ school_name }} {{ subject_name }} BECE Score Upload Analysis</h6>
              </div>
            </div>
            <!-- header end -->
          </div>
          <table class="table" v-if="uploadedStudents.length">
              <thead>
                  <tr>
                      <th scope="col">#</th>
                      <th scope="col">Student Name</th>
                      <th scope="col">Bece Registration No.</th>
                      <th scope="col" v-if="uploadedStudents&&uploadedStudents[0].ca">CAS</th>
                      <th scope="col" v-if="uploadedStudents&&uploadedStudents[0].cbt">OBJ</th>
                      <th scope="col" v-if="uploadedStudents&&uploadedStudents[0].score">Theory </th>
                      <th scope="col" v-if="uploadedStudents&&uploadedStudents[0].ca&&uploadedStudents[0].cbt&&uploadedStudents[0].score">Total</th>
                  </tr>
              </thead>
              <tbody  v-for="(data, index) in uploadedStudents" :key="index">
                  <tr>
                      <th scope="row">{{index+1}}</th>
                      <td>
                        <div class="widget-content p-0">
                              <div class="widget-content-wrapper">
                                <div class="widget-content-left mr-3">
                                  <img
                                    width="42"
                                    height="50"
                                    :src="data.image"
                                    alt=""
                                    class="rounded"
                                  />
                                </div>
                                <div class="widget-content-left">
                                  <div class="widget-heading">
                                    {{ data.student_fullname}}
                                  </div>
                                  <div class="widget-subheading">
                                    {{ data.gender }} 
                                  </div>
                                </div>
                              </div>
                            </div>
                      </td>
                      <td class="td_center">{{data.application_number}}</td>
                      <td class="td_center" v-if="data.ca">{{data.ca?data.ca:'-'}}</td>
                      <td class="td_center" v-if="data.cbt">{{data.cbt=='-'?0:data.cbt}}</td>
                      <td class="td_center" v-if="data.score">{{data.score}}</td>
                      <td class="font-weight-bold td_center" 
                      v-if="uploadedStudents&&uploadedStudents[0].ca&&uploadedStudents[0].cbt&&uploadedStudents[0].score"
                      >{{Number(data.ca?data.ca:0) + Number(data.score?data.score:0) + Number(data.cbt=='-'?0:data.cbt)}}</td>
                  </tr>
              </tbody>
          </table>
          <div class="d-block text-center card-footer" v-else>
              <div class="alert alert-info"> No record found!!!</div>
          </div>
        </vue-easy-print>
    </div>
  </transition>
</template>

<script>
    import Main from '@/Layout/Wrappers/baseLayout'
    import vueEasyPrint from "vue-easy-print";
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

    library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);


    export default {
    components: {
      vueEasyPrint,
    },
    layout: (h, page) => h(Main, [page]),
    props:[
        'uploadedStudents','school_name','subject_name'
    ],
    data: () => ({
        cas:false,
        obj:false,
        theory:false
    }),
    created(){
    },
  methods: {
    print(){
        this.$refs.easyPrint.print()
    }
  },
  mounted(){
  }

}
</script>
<style scoped>
  .logo{width: 80px;}
  .td_center{vertical-align: middle !important;}
  .head-title h4{ font-weight: 800; }
        .content-with-logo{margin-left: 40px; }
     @media Print {
    .reg-table {
      display: block !important;
    }
  }
</style>