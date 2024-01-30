<template>
  <div class="container">
      <!-- header begin -->
    <div class="row head-title">
        <div class="col-sm-12">
            <h4 class="text-center">
                OGUN STATE OF NIGERIA
            </h4>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12 content-with-logo ">
            <h5 class="text-center ">
            <span id="span1"  style="font-weight: 700;">MINISTRY OF EDUCATION,</span>
            <img class="img-flud rounded-circle logo order-sm-1" src="https://res.cloudinary.com/crownbirthltd/image/upload/v1635591356/vuowlqitoazfixtwsbdr.jpg" alt="image" >
            <span  id="span1" style="font-weight: 650;">SCIENCE & TECHNOLOGY ABEOKUTA.</span></h5>
        </div>
    </div>
    <!-- header end -->
  </div>
</template>

<script>
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
library.add(faTh);

export default {
  props:{
  },
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
  },
  data: () => ({
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    subschool: {},
  }),

  methods: {
      getSubSch() {
        axios
        .get(this.$route("app.current.sub-school"))
        .then((res) => {
            this.subschool = res.data;
        })
        .catch((err) => {
            // swal("Error", "Unable to fetch Local Govt Data ", "error");
        })
        .finally(() => {
            // this.getLgaLoading = false;
        });
      }
  },
  created() {
    //  this.getSubSch();
  }
};
</script>
<style scoped>
  table{
            font-size: 15px;
            padding: 0;
            margin: 0;
            width: 100%;
        }
        table, th,  td{
            border: 2px solid black;
            padding: 0px  10px 20px 10px;
        }
        .heading{
            height: 180px;
            writing-mode:vertical-rl;
                transform: rotate(180deg);}

        .header-text th{font-size: 15px; font-weight: 650;}
        .table, th, td {border: 1px solid black;}
        td {font-size: 13px;font-weight: 650;}
        .head-title h4{ font-weight: 800; }
        .content-with-logo{margin-left: 40px; }
        .Third_term{margin-right: 10px;}
        .logo{width: 80px;}
        .underline01{
            border:none; border-bottom:2px dotted black; display:inline-block; width:90%;
        }
        .underline02{
            border:none; border-bottom:2px dotted black; display:inline-block; width:40%;
        }
        .underline03{
            border:none; border-bottom:2px dotted black; display:inline-block; width:75%;
        }
        .underline04{border:none; border-bottom:2px dotted black; display:inline-block; width:58%;}
        .underline05{
            border:none; border-bottom:2px dotted black; display:inline-block; width:80%;
        }
        .underline06{border:none; border-bottom:2px dotted black; display:inline-block; width:60%;}
        .underline07{border:none; border-bottom:2px dotted black; display:inline-block; width:50%;}

        .underline08{
            border:none; border-bottom:2px dotted black; display:inline-block; width:68%;
        }
        .underline09{
        border-bottom:2px dotted black; display:inline-block; width:80%;
        }
        .underline010{
        margin-left: 185px; border:none; border-bottom:2px dotted black; display:inline-block; width:80%;
        }
        .underline011{
            border:none;
            border-bottom:2px dotted black; display:inline-block; width:80%;
        }
        .teach-General{
        font-weight: 600;
        }
        .underline012{
            border:none; border-bottom:2px dotted black; display:inline-block; width:27%;
        }
        .sign{
        font-weight: 600;
        }
        .underline013{
            border:none;border-bottom:2px dotted black; display:inline-block; width:45%;}

            .signture{
                margin-left:220px;
            }
            .underline014{
                border:none;
                border-bottom:2px dotted black; display:inline-block; width:87%;
            }
            .underline015{
                border:none; border-bottom:2px dotted black; display:inline-block; width:89%;
                padding-top: 20PX; margin-left: 110px;
            }
            .underline016{
                border:none; border-bottom:2px dotted black; display:inline-block; width:80%;
            }
            .underline017{
                border:none; border-bottom:2px dotted black; display:inline-block; width:80%;
            }
            .underline018{
                border:none;
                            border-bottom:2px dotted black; display:inline-block; width: 88%;
            }


        @media screen and (max-width:768px){

        .head-title h4{ font-size: 25px; padding-left:0px ;}
        .logo{ height: 40px; width: 40px; padding: 1px;}
        .content-with-logo #span1{ font-size: 7px;}
        .content-with-logo h5{margin-right: 15px;}
        .first-tabel{overflow: auto;
            white-space: nowrap;}
        .Third_term h5{ font-size: 14px; margin-top: 0px;
            margin-left: 15px; }
            .underline01{
                border:none; border-bottom:2px dotted black; display:inline-block; width:70%;
            }
            .underline02{
                border:none; border-bottom:2px dotted black; display:inline-block; width:50%;
            }
            .underline03{
                border:none; border-bottom:2px dotted black; display:inline-block; width:30%;
            }
            .underline04{
                border:none; border-bottom:2px dotted black; display:inline-block; width:30%;
            }
            .underline05{
                border:none; border-bottom:2px dotted black; display:inline-block; width:50%;
            }
            .underline06{
                border:none; border-bottom:2px dotted black; display:inline-block; width:50%;
            }
            .underline07{
                border:none; border-bottom:2px dotted black; display:inline-block; width:50%;
            }
            .year{display: block;}
            .underline08{
                border:none; border-bottom:2px dotted black; display:inline-block; width:50%;
            }
            .font-weight-bolder{
                font-size: 15px;
            }
            .underline09{
                border-bottom:2px dotted black; display:inline-block; width:43%;
            }
            .underline010{
                margin-left: 5px; border:none; border-bottom:2px dotted black; display:inline-block; width:100%;
                }
                .underline011{
                padding-top: 20px;  border:none; border-bottom:2px dotted black; display:block; width:100%;
                }
                .teach-General{
                    font-size: 17px;font-weight: 650px;

                }
                .underline012{
                    margin-left: 0px; border-bottom:2px dotted black; width: 30%;
                }
                .underline013{
                    border-bottom:2px dotted black; width:45%;
                    }
                    .signture{
                        margin-left: 10px;
                    }
                .underline014{
                    border:none;
                    border-bottom:2px dotted black; display:inline-block; width:87%;

                }
                .underline014{
                    border:none;
                    border-bottom:2px dotted black; display:inline-block; width:55%;
                }
                .underline015{
                    border:none; border-bottom:2px dotted black; display:inline-block; width:50%; padding-top: 20PX;
                    margin-left: 150px;
                }
                .school-stamp{
                    font-size: 8px;
                    padding-right: 30px;
                }
                .underline016{
                    border:none; border-bottom:2px dotted black; display:inline-block; width:50%;
                }
                .underline017{
                    border:none; border-bottom:2px dotted black; display:inline-block; width:60%;
                }
                .underline018{
                    border:none;
                                border-bottom:2px dotted black; display:inline-block; width: 50%;
                }

        }

        @media print {
            .container {
                padding:  10px 24px !important;
            }
            .heading{
                height: 190px;
                writing-mode: vertical-rl;
                transform: rotate(270deg);}

        }
</style>
