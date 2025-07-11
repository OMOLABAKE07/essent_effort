<template>
  <div>
    <div class="main-card mb-4 mt-4 card">
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
      <div class="card-header">
          <i class="header-icon pe-7s-culture icon-gradient bg-plum-plate"></i>Comment Bank 
      </div>
      <div class="card-body">
        <!-- <div role="alert" class="mbg-3 alert alert-info alert-dismissible fade show">
            <span class="fa fa-info-circle"></span> <strong>Note:</strong> <br>  For comments that involve including the student's gender,  
            the System would automatically check and input the student's gender. <br> 
            Pls add [@gender] before the comment. <br><br>
            <b>For example:</b> 
            <p>[@gender] is a very active student in class <br>
            <strong> Output:</strong> He is a very active student in class</p>
            <p>Exceptionally good at maths, so I hope [@gender] does the same in science, as well. <br>
            <strong> Output:</strong> Exceptionally good at maths, so I hope he 
            does the same in science, as well.</p>

        </div> -->
        <div class="row p-3">
              <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                <thead>
                  <tr>
                    <th width="15%" rowspan="2">Score Range</th>
                    <th colspan="3" class="text-center"><b>Attendance Affectives and Psychomotor Domain average</b></th>
                  </tr>
                  <tr class="text-center">
                    <th width="25%">0-2</th>
                    <th width="25%">3-4</th>
                    <th width="25%">5</th>
                  </tr>
                </thead>
                <tbody>
                  <tr class="inner"  v-for="(row, i) in bank_comments" :key="i">
                    <td>
                        {{ row.label }}
                    </td>
                    <td class="">
                      <div style="width: 250px; word-wrap: break-word; overflow-wrap: break-word" v-if="!row.editing1" class="remark_row" @click="selectComment(i, row)">
                            {{ row.comment1 == null ? 'Double click to start editing' : row.comment1 }}
                      </div>
                      <div style="display:flex" :id="'edit-'+ i" class="d-none">
                        <textarea class="form-control" style="border:2px solid black"
                          v-model="row.comment1"></textarea>
                        <button class="btn btn-primary btn-sm" @click="saveComment(row,i)">
                          <span class="input-group-text" v-if="getSaveLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                          Save
                        </button>
                      </div>
                    </td>
                  <td>
                      <div style="width: 250px;
                          word-wrap: break-word;
                          overflow-wrap: break-word" v-if="!row.editing2" class="remark_row" @click="selectCommentTwo(i, row)">
                          {{ row.comment2 == null ? 'Double click to start editing' : row.comment2 }}
                      </div>
                      <div style="display:flex" :id="'edit2-'+ i" class="d-none">
                            <textarea :id="'edit2-' + i" class="form-control" style="border:2px solid black"
                            v-model="row.comment2"></textarea>
                            <button class="btn btn-primary btn-sm" @click="saveComment(row,i)">
                            <span class="input-group-text" v-if="getSaveLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                            Save
                            </button>
                      </div>
                  </td>
                  <td>
                      <div style="width: 250px;
                          word-wrap: break-word;
                          overflow-wrap: break-word" v-if="!row.editing3" class="remark_row" @click="selectCommentThree(i, row)">
                          {{ row.comment3 == null ? 'Double click to start editing' : row.comment3 }}
                      </div>
                      <div style="display:flex" :id="'edit3-'+ i" class="d-none">
                            <textarea :id="'edit3-' + i" class="form-control" style="border:2px solid black"
                            v-model="row.comment3"></textarea>
                            <button class="btn btn-primary btn-sm"  @click="saveComment(row,i)">
                            <span class="input-group-text"  v-if="getSaveLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                            Save
                            </button>
                      </div>
                  </td>
                  </tr>
                </tbody>
              </table>
        </div>
      </div>
    </div>

  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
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
          VueElementLoading,
          "font-awesome-icon": FontAwesomeIcon,
      },
    layout: (h, page) => h(Main, [page]),
      data(){
          return {
              prevLabel: null,
              heading: "Comment Bank ",
              subheading:
              "Manage Result Comment Bank",
              icon: "vsm-icon pe-7s-culture",
              currentTab: 'tab1',
              school_id: " ",
              loading: false,
              editing1:false,
              editing2:false,
              editing3:false,
              comments:{},
              current_comment:{},
              bank_comments:'',
              getSaveLoading:false,

          }
      },
      methods: {
        selectComment(i, row) {
        this.bank_comments.forEach((element,index) => {

          if (index == i) {
            document.getElementById('edit-' + i).classList.remove('d-none');
            row.editing1 = false;
          } else{
            document.getElementById('edit-' + index).classList.add('d-none');
            row.editing1 = true;
          }
        });
      },
      selectCommentTwo(i, row) {
        this.bank_comments.forEach((element,index) => {
          if (index == i) {
            document.getElementById('edit2-' + i).classList.remove('d-none');
            row.editing2 = true;
            } else{
              document.getElementById('edit2-' + index).classList.add('d-none');
              row.editing2 = true;
          }
        });
      },

      selectCommentThree(i, row) {
          this.bank_comments.forEach((element,index) => {
            if (index == i) {
              document.getElementById('edit3-' + i).classList.remove('d-none');
              row.editing3 = true;
            } else{
              document.getElementById('edit3-' + index).classList.add('d-none');
              row.editing3 = true;
            }
          });
      },

      saveComment(row,i) {
        this.getSaveLoading = true;
        // console.log(row, i);
        row.editing1 = false;
        row.editing2 = false;
        row.editing3 = false;
        if (!row.comment1) {
          row.comment1 = null;
        } else {
          row.comment1 = row.comment1.trim() ?? 'Double click to start editing';
        }
        if (!row.comment2) {
          row.comment2 = null;
        } else {
          row.comment2 = row.comment2.trim() ?? 'Double click to start editing';
        }
        if (!row.comment3) {
          row.comment3 = null;
        } else {
          row.comment3 = row.comment3.trim() ?? 'Double click to start editing';
        }
        axios.post('/result/admin/comments/save', {
          data:row,
          sch_id: this.$page.props.auth.school.id
        })
        .then(response => {
          document.getElementById('edit-' + i).classList.add('d-none');
          document.getElementById('edit2-' + i).classList.add('d-none');
          document.getElementById('edit3-' + i).classList.add('d-none');
          toastr["success"](this.getMessage('SuccessMessage'), "Success");



        })
        .catch(error => {
          console.error(error);
        })
        .finally(() => {
          this.getSaveLoading = false;
        });
      },

        getLabels() {
          this.loading = true;
          axios.get('/result/admin/comments/fetch'
          )

            .then((response) => {

              this.editing1 = false;
              this.editing2 = false;
              this.editing3 = false;
              this.bank_comments = response.data.data.map((comment_label) => {
                const newLabel = `${comment_label.min_score} - ${comment_label.max_score}`;
                comment_label.label = newLabel;
                comment_label.editing1 = false;
                comment_label.editing2 = false;
                comment_label.editing3 = false;
                return comment_label;

              });
            })
            .catch(error => {
              console.log(error);

            }).finally(() => {
              this.editing1 = false;
              this.editing2 = false;
              this.editing3 = false;

              this.loading = false;
          });

        }
      },
      mounted(){
      this.getLabels();
    },
    created() {
      this.getLabels();

    }

  }
</script>

<style scoped>
  .Male {
      background-color: #bee5eb !important;
  }

  .Female {
      background-color: #d6d8db;
  }
  .inner >td{
      padding-top:15px !important;
      padding-bottom:15px !important;
  }
</style>
