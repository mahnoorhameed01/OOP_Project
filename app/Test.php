<?php

namespace App;
class Test {
    const A = 'A';
    const B ='B';
}

class Report {
    use A,B,C {
        A::export insteadOf B,C;
        B::export as exportB;
        C::export as exportC;
    }
}
