#include <iostream>
#include <string>
using namespace std;

class Employee {
private:
    int employeeId;
    string name;
    double monthlySalary;

public:
    Employee(int id, string employeeName, double salary) {
        employeeId = id;
        name = employeeName;

        if (salary >= 0) {
            monthlySalary = salary;
        } else {
            monthlySalary = 0;
            cout << "Negative salary is not allowed. Salary set to 0.\n";
        }
    }

    int getEmployeeId() const {
        return employeeId;
    }

    string getName() const {
        return name;
    }

    double getMonthlySalary() const {
        return monthlySalary;
    }

    bool updateSalary(double newSalary) {
        if (newSalary < 0) {
            cout << "Error: Salary cannot be negative";
            return false;
        }

        monthlySalary = newSalary;
        return true;
    }

    virtual void displayDetails() {
        cout << "Employee ID: " << employeeId << '\n';
        cout << "Name: " << name << '\n';
        cout << "Monthly Salary: " << monthlySalary << '\n';
    }

};

class Trainee : public Employee {
private:
    int trainingDuration;

public:
    Trainee(int id, string name, double salary, int duration)
        : Employee(id, name, salary) {
        trainingDuration = duration;
    }

    void displayDetails()  override {
        cout << "\nTrainee Details\n";
        Employee::displayDetails();
        cout << "Training Duration: " << trainingDuration;
             
    }
};

int main() {
    Employee e1(101, "Ali", 55000);
    Trainee t1(102, "Sara", 25000, 6);

    cout << "Employee Details "<<endl;
	
    e1.displayDetails();
    t1.displayDetails();

    e1.updateSalary(60000);
    cout << "Updated Salary: " << e1.getMonthlySalary()<<endl;

    cout << "\nTrying an invalid salary...\n";
    e1.updateSalary(-5000);

    return 0;
}


