
#include <iostream>
using namespace std;

float calculateAverage(int total, int n) {
	return total / n;
}

int main() {
	
	int n;
	int marks[100];
	int total = 0;
	int highest, lowest;
	int pass = 0, fail = 0;
	float average;
	
	cout << "Enter number of students: ";
	cin >> n;
	
	if (n <= 0 || n > 100) {
		cout << "invalid number of students!";
		return 0;
	}
	
	for (int i = 0; i < n; i++) {
		
		cout << "Enter marks of student "<< i + 1 <<": ";
		cin >> marks[i];
		
		while (marks[i] < 0 || marks[i] > 100) {
			cout << "invalid marks! Enter again: ";
			cin >> marks[i];
		}
		
		total += marks[i];
		
		if (marks[i] >= 50) {
			pass++;
		} else {
			fail++;
		}
	}
	
	highest = marks[0];
	lowest = marks[0];
	
	for (int i = 1; i < n; i++) {
		
		if (marks[i] > highest) {
			highest = marks[i];
		}
		
		if (marks[i] < lowest) {
			lowest = marks[i];
		}
	}
	

	average = calculateAverage(total, n);
	
	cout << "Total: " << total<<endl;
	cout << "Average: " << average<<endl;
	cout << "Highest: " << highest<<endl;
	cout << "Lowest: " << lowest<<endl;
	cout << "Passed: " << pass<<endl;
	cout << "Failed: " << fail<<endl;
	
	return 0;
}

