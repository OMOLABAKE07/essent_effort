<template>
  <div>
    <div class="app-inner-layout">
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>
      <div class="card">
        <div class="card-body" v-if="pageStatus">
          <div class="my-1">
            <tabs
              :tabs="tabs"
              :currentTab="currentTab"
              :wrapper-class="'body-tabs shadow-tabs'"
              :tab-class="'tab-item'"
              :tab-active-class="'tab-item-active'"
              :line-class="'tab-item-line'"
              @onClick="handleClick"
            />
          </div>
          <div class="col-md-12" v-if="currentTab === 'tab1'">
            <b-card class="mb-3" no-body>
              <template v-slot:title
                >Buildings
                <b-badge href="#" variant="info" id="Buildings" pill
                  ><i class="fa fa-question" aria-hidden="true"></i></b-badge
              ></template>
              <form action="" @submit.prevent="submitData">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />

                <div class="mb-3 card shadow-none">
                  <div class="card-header-tab card-header">
                    Tell us about your school infrastructure. Lets start with
                    your buiding /buildings information
                  </div>
                  <div class="card-body shadow-none">
                    <div class="question col-md-4">
                      <h5>
                        <label for="q">How many buildings do you have ?</label>
                      </h5>
                      <div class="input-group">
                        <input
                          min="0"
                          type="number"
                          class="form-control"
                          placeholder=""
                          id="q"
                          v-model="buildingNo"
                        />
                        <div class="input-group-prepend">
                          <button
                            class="btn btn-success"
                            type="button"
                            @click="generateCards()"
                          >
                            Generate
                          </button>
                        </div>
                      </div>
                    </div>
                    <div
                      v-if="errorMssg.length"
                      class="my-2 alert alert-danger shadow-sm"
                    >
                      <ul class="ul" style="">
                        <li v-for="(e, i) in errorMssg" :key="i">
                          <h5>{{ e.msg }}</h5>
                        </li>
                      </ul>
                    </div>
                    <div class="container px-0" v-if="form.length && isReady">
                      <div class="row">
                        <div
                          class="col-md-6 mb-2"
                          v-for="(b, i) in form"
                          :key="i"
                        >
                          <div class="card mb-2">
                            <div class="card-header">
                              <h6>Building {{ i + 1 }}</h6>
                              <div
                                class="
                                  btn-actions-pane-right
                                  text-capitalize
                                  actions-icon-btn
                                "
                              >
                                <i
                                  @click="removeBuilding(i)"
                                  class="text-danger fa fa-trash ml-3"
                                  style="cursor: pointer"
                                  >remove</i
                                >
                              </div>
                            </div>
                            <div class="card-body">
                              <div class="row">
                                <div class="col-md-6 mb-1">
                                  <div class="input-group">
                                    <div class="input-group-append">
                                      <span class="input-group-text">
                                        Building Name
                                      </span>
                                    </div>
                                    <input
                                      required
                                      type="text"
                                      v-model="form[i].bname"
                                      class="form-control"
                                      name=""
                                      :id="'bname' + i"
                                    />
                                  </div>
                                </div>
                                <div class="col-md-6 mb-1">
                                  <div class="input-group">
                                    <div class="input-group-append">
                                      <span class="input-group-text">
                                        Building Status
                                      </span>
                                    </div>
                                    <select
                                      type="text"
                                      required
                                      class="form-control"
                                      name=""
                                      v-model="form[i].bstatus"
                                    >
                                      <option :value="null">select</option>
                                      <option
                                      
                                        value="good_condition"
                                      >
                                        Good
                                      </option>
                                      <option
                                      
                                        value="minor_repair"
                                      >
                                        Minor Repair
                                      </option>
                                       <option
                                      
                                        value="major_repair"
                                      >
                                        Major Repair
                                      </option>
                                    </select>
                                    
                                  </div>
                                </div>
                              </div>
                              <div class="row mt-3">
                                <div class="col-md-12 mb-3">
                                  
                                  <input multiple hidden type="file" :class="`generateBuildings${i}`" @change="handleImage(i)">
                                  <div class="alert alert-info">
                                    <p class="mb-1">
                                      You are required to upload the front, right, back, and left picture  of your building
                                      Please find the image format below.
                                    </p>
                                      <strong>Attach Building Images</strong>
                                    <button
                                      type="button"
                                      class="btn mb-1 btn-sm btn-primary"
                                      @click="openDocument(i)"
                                      :disabled="form[i].building_images.length==4"
                                    >
                                      Attach
                                    </button>
                                    <div class="text-right mt-1 mb-1">
                                      <span class="alert alert-warning">
                                        Valid Ext {{validExtensions.map(el => el.name).join(" * ")}}
                                      </span>
                                    </div>

                                  </div>
                                </div>
                                
                              </div>
                              <div class="row" >
                                <div class="text-center col-md-3">
                                  <span>Front view</span>
                                </div>
                                 <div class="text-center col-md-3">
                                  <span>Right view</span>
                                </div>
                                 <div class="text-center col-md-3">
                                  <span>Back view</span>
                                </div>
                                 <div class="text-center col-md-3">
                                  <span>Left view</span>
                                </div>
                              </div>
                              
                              <div class="row " v-if="form[i].building_images.length==0" :class="`imageContainer${i}`">
                                  <div class="col-md-3 mb-3">
                                    <!-- <span>Front view</span> -->
                                    <img
                                      src="/images/tams.jpeg"
                                      alt=""
                                      width="60"
                                      height="60"
                                    />
                                  </div>
                                  <div class="col-md-3 mb-3">
                                    <!-- <span>Right view</span> -->
                                    <img
                                      src="/images/tams.jpeg"
                                      alt=""
                                      width="60"
                                      height="60"
                                    />
                                  </div>
                                  <div class="col-md-3 mb-3">
                                    <!-- <span>Back view</span> -->
                                    <img
                                      src="/images/tams.jpeg"
                                      alt=""
                                      width="60"
                                      height="60"
                                    />
                                  </div>
                                  <div class="col-md-3 mb-3">
                                    <!-- <span>Left view</span> -->
                                    <img
                                      src="/images/tams.jpeg"
                                      alt=""
                                      width="60"
                                      height="60"
                                    />
                                  </div>
                              </div>
                              <div class="row " v-else :class="`imageContainer${i}`">
                                <div class="col-md-3 mb-3 text-center" v-for="(im, indd) in form[i].building_images " :key="indd">
                                  <!-- <span>Front view</span> -->
                                  <img
                                    :src="im.src"
                                    alt=""
                                    width="60"
                                    height="60"
                                  />
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-12">
                                  <div class="input-group">
                                    <div class="input-group-append">
                                      <span class="input-group-text">
                                        How many rooms ?
                                      </span>
                                    </div>
                                    <input
                                      required
                                      min="0"
                                      type="number"
                                      v-model="form[i].noOfRooms"
                                      class="form-control"
                                      name=""
                                      :id="'br' + i"
                                    />
                                    <div class="input-group-prepend">
                                      <button
                                        class="btn btn-success"
                                        type="button"
                                        @click="
                                          generateRooms(
                                            i,
                                            Number(form[i].noOfRooms)
                                          )
                                        "
                                      >
                                        Add details
                                      </button>
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <div class="my-3">
                                <div
                                  class="my-2 alert alert-info shadow-sm"
                                  v-if="form[i].rooms != ''"
                                >
                                  <div
                                    class="row"
                                    v-for="(r, ind) in form[i].rooms"
                                    :key="ind"
                                  >
                                    <div class="col-md-4 mb-2">
                                      <label :for="'rn' + ind">Room name</label>
                                      <input
                                        type="text"
                                        required
                                        class="form-control"
                                        name=""
                                        :id="'rn' + ind"
                                        v-model="form[i].rooms[ind].roomName"
                                      />
                                    </div>
                                    <div class="col-md-4 mb-2">
                                      <label :for="'rt' + ind">Room type</label>
                                      <select
                                        type="text"
                                        required
                                        class="form-control"
                                        name=""
                                        :id="'rt' + ind"
                                        v-model="form[i].rooms[ind].roomType"
                                      >
                                        <option value="">select</option>
                                        <option
                                          v-for="(r, rt) in roomTypes"
                                          :key="rt"
                                          :value="r.name"
                                        >
                                          {{ r.name }}
                                        </option>
                                      </select>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                      <label :for="'rc' + ind"
                                        >Room condition</label
                                      >

                                      <div class="input-group">
                                        <select
                                          type="text"
                                          required
                                          class="form-control"
                                          name=""
                                          :id="'rt' + ind"
                                          v-model="
                                            form[i].rooms[ind].roomCondition
                                          "
                                        >
                                          <option value="">select</option>
                                          <option value="good">Good</option>
                                          <option value="bad">Bad</option>
                                        </select>
                                        <div class="input-group-prepend">
                                          <i
                                            @click="removeRoom(i, ind)"
                                            class="text-danger fa fa-trash ml-3"
                                            style="cursor: pointer"
                                          ></i>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                                <div
                                  class="mt-2 alert alert-warning shadow-sm"
                                  v-else
                                >
                                  <h5>No room found</h5>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card-footer" v-if="form.length">
                  <button type="submit" class="btn btn-primary btn-lg btn-sm">
                    Save Building information
                  </button>
                </div>
              </form>
            </b-card>
          </div>

          <div class="col-md-12" v-if="currentTab === 'tab2'">
            <b-card class="mb-3" no-body>
              <template v-slot:title
                >Furniture
                <b-badge href="#" variant="info" id="Students" pill
                  ><i class="fa fa-question" aria-hidden="true"></i></b-badge
              ></template>
              <b-popover
                :target="'Furniture'"
                :placement="'right'"
                title="Furniture Help"
                triggers="hover focus"
                :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'"
              >
              </b-popover>
              <form action="">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="mb-3 card shadow-none">
                  <div class="card-header-tab card-header">
                    Tell us about your school furnitures.
                  </div>
                  <div class="card-body shadow-none">
                    <form action="" @submit.prevent="saveFurniture">
                      <div
                        class="container-fluid border-bottom"
                        style="padding-bottom: 50px"
                      >
                        <h4>Learner's furniture information</h4>
                        <div class="row mt-3">
                          <div class="col-md-6 mb-2">
                            <div class="card">
                              <div class="card-body">
                                <h5 class="mb-2">Desk information</h5>
                                <div class="input-group mb-2">
                                  <div class="input-group-append">
                                    <div class="input-group-text">
                                      One Sitter
                                    </div>
                                  </div>
                                  <input
                                    type="number"
                                    required
                                    v-model="
                                      form2.no_of_learners_desk_one_sitter
                                    "
                                    class="form-control"
                                  />
                                </div>
                                <div class="input-group mb-2">
                                  <div class="input-group-append">
                                    <div class="input-group-text">
                                      Two Sitter
                                    </div>
                                  </div>
                                  <input
                                    type="number"
                                    required
                                    v-model="
                                      form2.no_of_learners_desk_two_sitter
                                    "
                                    class="form-control"
                                  />
                                </div>
                                <div class="input-group mb-2">
                                  <div class="input-group-append">
                                    <div class="input-group-text">
                                      Three Sitter
                                    </div>
                                  </div>
                                  <input
                                    type="number"
                                    required
                                    v-model="
                                      form2.no_of_learners_desk_three_sitter
                                    "
                                    class="form-control"
                                  />
                                </div>
                                <div class="input-group mb-2">
                                  <div class="input-group-append">
                                    <div class="input-group-text">
                                      Four Sitter
                                    </div>
                                  </div>
                                  <input
                                    type="number"
                                    required
                                    v-model="
                                      form2.no_of_learners_desk_four_sitter
                                    "
                                    class="form-control"
                                  />
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-6 mb-2">
                            <div class="card">
                              <div class="card-body">
                                <h5>Chair information</h5>
                                <div class="input-group mb-2">
                                  <div class="input-group-append">
                                    <div class="input-group-text">
                                      One Sitter
                                    </div>
                                  </div>
                                  <input
                                    type="number"
                                    required
                                    v-model="
                                      form2.no_of_learners_chair_one_sitter
                                    "
                                    class="form-control"
                                  />
                                </div>
                                <div class="input-group mb-2">
                                  <div class="input-group-append">
                                    <div class="input-group-text">
                                      Two Sitter
                                    </div>
                                  </div>
                                  <input
                                    type="number"
                                    required
                                    v-model="
                                      form2.no_of_learners_chair_two_sitter
                                    "
                                    class="form-control"
                                  />
                                </div>
                                <div class="input-group mb-2">
                                  <div class="input-group-append">
                                    <div class="input-group-text">
                                      Three Sitter
                                    </div>
                                  </div>
                                  <input
                                    type="number"
                                    required
                                    v-model="
                                      form2.no_of_learners_chair_three_sitter
                                    "
                                    class="form-control"
                                  />
                                </div>
                                <div class="input-group mb-2">
                                  <div class="input-group-append">
                                    <div class="input-group-text">
                                      Four Sitter
                                    </div>
                                  </div>
                                  <input
                                    type="number"
                                    required
                                    v-model="
                                      form2.no_of_learners_chair_four_sitter
                                    "
                                    class="form-control"
                                  />
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="container-fluid" style="padding-top: 50px">
                        <h4 class="mb-4">General information</h4>

                        <div class="card">
                          <div class="card-body">
                            <div class="row">
                              <div class="col-md-3 mb-2">
                                <div class="input-group">
                                  <div class="input-group-append">
                                    <div class="input-group-text">
                                      Total Teacher's Furniture.
                                    </div>
                                  </div>
                                  <input
                                    type="number"
                                    required
                                    class="form-control"
                                    name=""
                                    id=""
                                    v-model="form2.no_of_teachers_furniture"
                                  />
                                </div>
                              </div>

                              <div class="col-md-3 mb-3">
                                <div class="input-group">
                                  <div class="input-group-append">
                                    <div class="input-group-text">
                                      Total Library's Furniture.
                                    </div>
                                  </div>
                                  <input
                                    type="number"
                                    required
                                    class="form-control"
                                    id=""
                                    v-model="form2.no_of_library_furniture"
                                  />
                                </div>
                              </div>
                              <div class="col-md-3 mb-3">
                                <div class="input-group">
                                  <div class="input-group-append">
                                    <div class="input-group-text">
                                      Total Useable Computer.
                                    </div>
                                  </div>
                                  <input
                                    type="number"
                                    required
                                    class="form-control"
                                    id=""
                                    v-model="form2.no_of_useableComputer"
                                  />
                                </div>
                              </div>
                              <div class="col-md-3 mb-3">
                                <div class="input-group">
                                  <div class="input-group-append">
                                    <div class="input-group-text">
                                      Total No Of Generator.
                                    </div>
                                  </div>
                                  <input
                                    type="number"
                                    required
                                    class="form-control"
                                    id=""
                                    v-model="form2.no_of_generator"
                                  />
                                </div>
                              </div>
                              <div class="col-12">
                                <!-- <h5>SOURCE OF ELECTRICITY </h5> -->
                              </div>
                              <div class="col-md-4 mb-2 border-right">
                                <p class="text-center">
                                  <strong>Public Power Supply</strong>
                                </p>
                                <div class="custom-control custom-radio">
                                  <div class="row">
                                    <div class="col-6 text-center">
                                      <input
                                        required
                                        type="radio"
                                        class="custom-control-input"
                                        v-model="form2.public_power_supply"
                                        id="customRadio"
                                        name="example1"
                                        value="YES"
                                      />
                                      <label
                                        class="custom-control-label"
                                        for="customRadio"
                                        >Yes</label
                                      >
                                    </div>
                                    <div class="col-6 text-center">
                                      <input
                                        required
                                        type="radio"
                                        class="custom-control-input"
                                        id="customRadio1"
                                        v-model="form2.public_power_supply"
                                        name="example1"
                                        value="NO"
                                      />
                                      <label
                                        class="custom-control-label"
                                        for="customRadio1"
                                        >No</label
                                      >
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <div class="col-md-4 mb-2 border-right">
                                <p class="text-center">
                                  <strong>Playground</strong>
                                </p>
                                <div class="custom-control custom-radio">
                                  <div class="row">
                                    <div class="col-6 text-center">
                                      <input
                                        required
                                        type="radio"
                                        class="custom-control-input"
                                        v-model="form2.playground"
                                        id="customRadio209"
                                        name="example2"
                                        value="YES"
                                      />
                                      <label
                                        class="custom-control-label"
                                        for="customRadio209"
                                        >Yes</label
                                      >
                                    </div>
                                    <div class="col-6 text-center">
                                      <input
                                        required
                                        type="radio"
                                        class="custom-control-input"
                                        id="customRadio309"
                                        v-model="form2.playground"
                                        name="example2"
                                        value="NO"
                                      />
                                      <label
                                        class="custom-control-label"
                                        for="customRadio309"
                                        >No</label
                                      >
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <div class="col-md-4 mb-2">
                                <p>
                                  <strong>Others</strong>
                                </p>
                                <input
                                  type="text"
                                  class="form-control"
                                  required
                                  v-model="form2.others"
                                  id="others"
                                  name="others"
                                />
                              </div>
                              <!-- GATES -->
                              <div class="col-md-4 mb-2 border-right">
                                <p class="text-center">
                                  <b>Fence Wall (with gate)</b>
                                </p>
                                <div class="custom-control custom-radio">
                                  <div class="row">
                                    <div class="col-6 text-center">
                                      <input
                                        type="radio"
                                        class="custom-control-input"
                                        v-model="form2.fence_wall_gate"
                                        id="customRadio904"
                                        name="example109"
                                        required
                                        value="YES"
                                      />
                                      <label
                                        class="custom-control-label"
                                        for="customRadio904"
                                        >Yes</label
                                      >
                                    </div>
                                    <div class="col-6 text-center">
                                      <input
                                        type="radio"
                                        class="custom-control-input"
                                        id="customRadio9033"
                                        v-model="form2.fence_wall_gate"
                                        name="example109"
                                        required
                                        value="NO"
                                      />
                                      <label
                                        class="custom-control-label"
                                        for="customRadio9033"
                                        >No</label
                                      >
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <div class="col-md-4 mb-2 border-right">
                                <p class="text-center">
                                  <b>Fence Wall (without gate)</b>
                                </p>
                                <div class="custom-control custom-radio">
                                  <div class="row">
                                    <div class="col-6 text-center">
                                      <input
                                        required
                                        type="radio"
                                        class="custom-control-input"
                                        v-model="form2.fence_no_gate"
                                        id="customRadio900"
                                        name="example1099"
                                        value="YES"
                                      />
                                      <label
                                        class="custom-control-label"
                                        for="customRadio900"
                                        >Yes</label
                                      >
                                    </div>
                                    <div class="col-6 text-center">
                                      <input
                                        required
                                        type="radio"
                                        class="custom-control-input"
                                        id="customRadio980"
                                        v-model="form2.fence_no_gate"
                                        name="example1099"
                                        value="NO"
                                      />
                                      <label
                                        class="custom-control-label"
                                        for="customRadio980"
                                        >No</label
                                      >
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="container text-right">
                        <button type="submit" class="btn btn-success">
                          Save
                        </button>
                      </div>
                    </form>
                  </div>
                </div>
              </form>
            </b-card>
          </div>
        </div>
        <div class="card-body" v-else>
          <div class="alert alert-info">
            <h5>Please Log in as a school admin to continue</h5>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle.vue";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Sparkline from "vue-sparklines";
import Tabs from "vue-tabs-with-active-line";

import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faCalendarAlt,
  faAngleDown,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faArrowLeft,
  faArrowRight,
  faCog,
  faDotCircle,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faAngleDown,
  faCalendarAlt,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faCog,
  faArrowLeft,
  faArrowRight,
  faDotCircle
);
const TABS = [
  {
    title: '<i class="badge badge-pill badge-primary">1</i>  Buildings.',
    value: "tab1",
    disabled: false,
  },
  {
    title: '<i class="badge badge-pill badge-primary">2</i>  Furniture.',
    value: "tab2",
    disabled: false,
  },
];
export default {
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Sparkline,
    PageTitle,
    VueElementLoading,
    Pagination,
    Tabs,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "School Infrastructure   Information ",
    subheading: "",
    icon: "pe-7s-study icon-gradient bg-ripe-malin",
    loading: false,
    form: [],
    tabs: TABS,
    currentTab: "tab1",
    buildingNo: 1,
    noOfBuilding: 0,
    isReady: false,
    errorMssg: [],
    roomTypes: [],
    form2: {},
    images: [],
    pageStatus: false,
    validExtensions:[{name:'jpg', ext:'image/jpeg'},{name:' jpeg',ext:'image/jpeg'}, {name:'png', ext:'image/png'}],
  }),
  methods: {
    // method to get the next page of items
    getNextPage(k) {
      this.getPaginatedSchools(this.filters, k);
    },
    openDocument(i){
      document.querySelector(`.generateBuildings${i}`).click();

    },
    handleImage(ind){
      let generateBuildings = document.querySelector(`.generateBuildings${ind}`).files;
      if(4 - this.form[ind].building_images.length  < generateBuildings.length) {
        return this.$swal("Error", "You cannot upload more than 4 images ", "error");
      }
      for(
        let i = 0;
        i < generateBuildings.length;
        i++
      ){
        
        let validateFile=this.validExtensions.some(el => el.ext == generateBuildings[i].type);
        if(!validateFile) {
           this.errorMessage="Invalid file uploaded. Please select file between the format of valid extensions as listed above"
           break;
        } 
        this.errorMessage="";
        let obj={
          "src": URL.createObjectURL(generateBuildings[i]),
        }
        let file = generateBuildings[i];
        let reader = new FileReader();
        reader.onloadend = (e) => {
          let photo = e.target;
          obj.file= photo.result;
        };
        reader.readAsDataURL(file);
        this.form[ind].building_images.push(obj)
      }
    // this.showImages(ind);
    },
    showImages(i){
      console.log(this.form[i].building_images)
     var imageContainer = document.querySelector(`.imageContainer${i}`); 
     imageContainer.innerHTML='';
     this.form[i].building_images.forEach((item,i) => {
      imageContainer.innerHTML += `
       <div class="col-md-3 text-center mb-3">
          <img
            src="${item.src}"
            alt=""
           style="width:100%;height:100px"
          />
        </div>
        
        
        
      `
     })
    },
    handleClick(newTab) {
      var tab = newTab.replace("tab", "");
      if (tab == "1") {
        this.currentTab = newTab;
      }
      if (tab == "2") {
        this.currentTab = newTab;
      }
    },
    generateCards() {
      if (this.buildingNo < 1) {
        this.buildingNo = 1;
        return toastr.error("You can only input a number above zero");
      }
      if (Number(this.buildingNo) < Number(this.noOfBuilding)) {
        this.form.splice(Number(this.buildingNo) - Number(this.noOfBuilding));
        this.noOfBuilding = Number(this.buildingNo);
      } else {
        let arr = [];
        for (
          let i = 0;
          i < Number(this.buildingNo) - Number(this.noOfBuilding);
          i++
        ) {
          arr.push({
            bname: `Building ${Number(this.noOfBuilding) + i + 1}`,
            noOfRooms: "",
            prevRoomCount: 0,
            rooms: [],
            building_images:[],
            // img_count:0
          });
        }
        if (this.form.length) this.form.push(...arr);
        else this.form = arr;

        this.isReady = true;
        this.noOfBuilding = Number(this.buildingNo);
      }
    },
    generateRooms(bI, n) {
      if (n < 1) {
        this.form[bI].noOfRooms = 0;
        return toastr.error("You can only input a number above zero");
      } else if (n < Number(this.form[bI].prevRoomCount)) {
        this.form[bI].rooms.splice(n - Number(this.form[bI].prevRoomCount));
        this.form[bI].prevRoomCount = n;
      } else {
        let arr = [];
        for (let i = 0; i < n - Number(this.form[bI].prevRoomCount); i++) {
          arr.push({
            roomName: `Room ${i + 1}`,
            roomType: "",
            roomCondition: "",
          });
        }
        if (this.form[bI].rooms.length) this.form[bI].rooms.push(...arr);
        else this.form[bI].rooms = arr;
        this.form[bI].prevRoomCount = n;
        // this.isReady=true
        // this.noOfBuilding=Number(this.buildingNo)
      }
    },
    removeBuilding(ind) {
      this.form.splice(ind, 1);
      if (this.noOfBuilding > 0) this.noOfBuilding -= 1;
    },
    removeRoom(bI, rI) {
      this.form[bI].rooms.splice(rI, 1);
      this.form[bI].prevRoomCount -= 1;
    },
    submitData() {
      let errorObj = [];
      this.form.forEach((item) => {
        if (Number(item.noOfRooms) > 0 && item.rooms.length == 0) {
          errorObj.push({
            msg: `Please describe room information for ${item.bname}`,
          });
        }
         if (item.building_images.length < 4) {
          errorObj.push({
            msg: `${item.bname} requires 4 images ${item.building_images.length} uploaded`,

          });
        }
      });
      if (errorObj.length) {
        this.errorMssg = errorObj;
        document.body.scrollTop = document.documentElement.scrollTop = 0;
        return toastr.error("Room details not defined");
      }

      let payload = {
        school_id: this.$page.props.auth.school.id,
        buildings: this.form,
        session_term_id: this.$page.props.active_session.id,
      };
      if (!payload.school_id) {
        return toastr.error("You need to login as a school administrator");
      }
      this.loading = true;
      axios
        .post(
          this.route(
            "core.structure.school.infrastructure.save_school_buildings"
          ),
          payload
        )
        .then((res) => {
          this.loading = false;
          this.form = [];
          this.buildingNo = 1;
          this.noOfBuilding = 0;
          toastr.success("Building information successfully save");
          this.getData();
        })
        .catch((er) => {
          this.loading = false;

          toastr.error(er.response.data.message);
        })
        .finally(() => {
          this.loading = false;
        });
      //   console.log(this.$page.props.auth.school.id);
    },
    saveFurniture() {
      this.loading = true;

      let payload = {
        session_term_id: this.$page.props.active_session.id,
        school_id: this.$page.props.auth.school.id,
        furnitures: {
          fence_no_gate: this.form2.fence_no_gate,
          no_of_generator: this.form2.no_of_generator,
          fence_wall_gate: this.form2.fence_wall_gate,
          no_of_learners_furniture: this.form2.no_of_learners_furniture,
          no_of_useableComputer: this.form2.no_of_useableComputer,
          no_of_library_furniture: this.form2.no_of_library_furniture,
          no_of_teachers_furniture: this.form2.no_of_teachers_furniture,
          others: this.form2.others,
          playground: this.form2.playground,
          public_power_supply: this.form2.public_power_supply,
          no_of_learners_chair_one_sitter:
            this.form2.no_of_learners_chair_one_sitter,
          no_of_learners_chair_two_sitter:
            this.form2.no_of_learners_chair_two_sitter,
          no_of_learners_chair_three_sitter:
            this.form2.no_of_learners_chair_three_sitter,
          no_of_learners_chair_four_sitter:
            this.form2.no_of_learners_chair_four_sitter,
          no_of_learners_desk_one_sitter:
            this.form2.no_of_learners_desk_one_sitter,
          no_of_learners_desk_two_sitter:
            this.form2.no_of_learners_desk_two_sitter,
          no_of_learners_desk_three_sitter:
            this.form2.no_of_learners_desk_three_sitter,
          no_of_learners_desk_four_sitter:
            this.form2.no_of_learners_desk_four_sitter,
        },
      };
      if (!payload.school_id) {
        return toastr.error("You need to login as a school administrator");
      }
      axios
        .post(
          this.route(
            "core.structure.school.infrastructure.save_school_furnitures"
          ),
          payload
        )
        .then((res) => {
          this.loading = false;

          toastr.success("Furniture information successfully save");
          this.getData();
        })
        .catch((er) => {
          this.loading = false;

          toastr.error(er.response.data.message);
        })
        .finally(() => {
          this.loading = false;
        });
      //   console.log(this.$page.props.auth.school.id);
    },
    getData() {
      this.loading = true;
      axios
        .post(this.route("core.structure.school.infrastructure.all"), {})
        .then((res) => {
          if (res.data.buildings && res.data.buildings.length) {
            this.form = res.data.buildings;
            this.buildingNo = this.form.length;
            this.noOfBuilding = this.buildingNo;
            this.loading = false;
            this.isReady = true;
          }
          if (res.data.furnitures && res.data.furnitures !== null) {
            this.form2 = res.data.furnitures;
          }
          this.loading = false;
        })
        .catch((err) => {
          toastr.error(err.response.data.message);
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    fetchRoomTypes() {
      axios
        .get(this.route("core.structure.school.infrastructure.room-types"))
        .then((res) => {
          this.roomTypes = res.data;
        })
        .catch((err) => {
          toastr.success(err.response.data.message);
        });
    },
  },
  mounted() {
    if (undefined != this.$page.props.auth.school.id) {
      this.pageStatus = true;
      this.fetchRoomTypes();
      this.getData();
    }
  },
};
</script>
<style scoped>
.widget-chart {
  text-align: center;
  padding: 1.5rem !important;
  position: relative;
}
.widget-chart2 .widget-chart-flex .widget-numbers {
  font-weight: 400 !important;
}

.widget-chart2 .widget-chart-flex .widget-title {
  font-size: 1rem !important;
}

.widget-chart2 .widget-chart-flex .widget-subtitle {
  font-size: 1rem !important;
  line-height: 1.75;
}

.widget-chart .widget-numbers {
  font-weight: 700 !important;
  font-size: 1rem !important;
  display: block;
  line-height: 1;
  margin: 0.4rem auto;
}
/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* Firefox */
input[type="number"] {
  -moz-appearance: textfield;
}
</style>
