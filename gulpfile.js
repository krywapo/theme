const gulp = require('gulp');
const uglify = require('gulp-uglify');
const concat = require('gulp-concat');
const autoprefixer = require('gulp-autoprefixer');
const cssmin = require('gulp-cssnano');
const babel = require('gulp-babel');
const sourcemaps = require('gulp-sourcemaps');
const less = require('gulp-less');

function compileLess() {  
    gulp.src('assets/css/partials/*.less')
        .pipe(sourcemaps.init())
        .pipe(less())
        .pipe(autoprefixer({
            cascade: false,
            flexbox: true,
            add: true
        }))
        .pipe(sourcemaps.write())
        .pipe(gulp.dest('assets/css/partials'));

        return new Promise(function(resolve, reject) {
            resolve();
        });
}; 

function minifyCss() {
    gulp.src([
        'assets/css/partials/styles.css',
    ])
        .pipe(concat('styles.min.css'))
        .pipe(autoprefixer())
        .pipe(cssmin({
            discardComments: {removeAll: true},
            safe: true
        }))
        .pipe(gulp.dest('assets/css/min'));

        return new Promise(function(resolve, reject) {
            resolve();
        });
};

function minifyJs() {
    return gulp.src('assets/js/*.js')
        .pipe(babel({
            presets: ['@babel/env']
        }))
        .pipe(concat('scripts.min.js'))
        .pipe(uglify())
        .pipe(gulp.dest('assets/js/min'))
};

exports.default = function() {
    gulp.watch('assets/css/partials/*.less', compileLess);
    gulp.watch('assets/css/partials/styles.css', minifyCss);
    gulp.watch('assets/js/scripts.js', minifyJs);
    gulp.watch('assets/js/google-map.js', minifyJs);
    gulp.watch('assets/css/partials/*.less', minifyJs);
};
