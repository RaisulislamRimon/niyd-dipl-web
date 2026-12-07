// ====================================
// ====================================
// 1.A
// ====================================
// ====================================

let name;
let age;
let isStudent;

name = "Rimon";
age = 20;
isStudent = true;

console.log(name, age, isStudent);

// ====================================
// 1.B
// ====================================

// write a program to calcualte the sum

let num1 = 20;
let num2 = 30;

let sum = num1 + num2;

console.log(sum);

// difference

let diff = num2 - num1;

console.log(diff);

// product

let product = num1 * num2;

console.log(product);

// quotient

let quotient = num1 / num2;

console.log(quotient);

// ====================================
// 1.C
// ====================================

let number = 10;
// let number = 11;

if (number % 2 == 0) {
  console.log("Number is Even");
} else {
  console.log("Number is Odd");
}

// ====================================
// 1.D
// ====================================

let first = 5;
let second = "5";

console.log(first == second, ", == is used");

console.log(first === second, ", === is used");

// ====================================
// ====================================
// 2.A
// ====================================
// ====================================

// let marks = prompt("Enter your marks: ");
let marks = 100;

if (marks > 100) {
  console.log("Invalid Marks");
} else if (marks >= 80) {
  console.log("Grade: A+");
} else if (marks >= 70) {
  console.log("Grade: A");
} else if (marks >= 60) {
  console.log("Grade: A-");
} else if (marks >= 50) {
  console.log("Grade: B");
} else if (marks >= 40) {
  console.log("Grade: C");
} else if (marks < 40 && marks >= 0) {
  console.log("Grade: F");
} else {
  console.log("Invalid Marks");
}

// ====================================
// 2.B
// ====================================

for (let i = 1; i <= 100; i++) {
  if (i % 5 == 0) {
    console.log(i);
  }
}

// ====================================
// 2.C
// ====================================

function factorial(number) {
  let result = 1;
  for (let i = 1; i <= number; i++) {
    result = result * i;
  }
  return result;
}

console.log(factorial(5));

// ====================================
// ====================================
// 3.A
// ====================================
// ====================================

const students = [
  { name: "Rahim", marks: 85 },
  { name: "Karim", marks: 65 },
  { name: "Sumon", marks: 92 },
  { name: "Jamal", marks: 45 },
];

let highest = students[0];

console.log(highest);
console.log(highest.marks);
let total_students = students.length;
// console.log(students.length);
console.log(total_students);

for (let i = 1; i < total_students; i++) {
  if (students[i].marks > highest.marks) {
    highest = students[i];
  }
}

console.log("Name: ", highest.name);
console.log("Marks: ", highest.marks);

// ====================================
// 3.B
// ====================================

let total = 0;

for (let i = 0; i < total_students; i++) {
  total = total + students[i].marks;
}

let average = total / students.length;

console.log("Average Marks: ", average);

// ====================================
// 3.C
// ====================================

let passed_students = [];

for (let i = 0; i < total_students; i++) {
  // console.log(i);
  // console.log(students[i]);
  // console.log(students[i].marks);
  if (students[i].marks >= 60) {
    // console.log(["Students Passed"]);
    // console.log(students[i]);
    passed_students.push(students[i]);
  }
}

console.log(passed_students);

// ====================================
// 3.D
// ====================================

students.forEach((student) => {
  console.log(
    "Student Name: ",
    student.name,
    ", Student Marks: ",
    student.marks,
  );
});
